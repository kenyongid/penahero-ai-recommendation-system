from itertools import count
import os
import json
import time
import pandas as pd
from pathlib import Path
from datetime import datetime

from dotenv import load_dotenv
from datasets import Dataset
from groq import RateLimitError

from ragas import evaluate
from ragas.metrics import (
    answer_relevancy,
    faithfulness,
    context_precision,
    context_recall,
)
from ragas.llms import LangchainLLMWrapper
from ragas.embeddings import LangchainEmbeddingsWrapper
from langchain_google_genai import ChatGoogleGenerativeAI
from langchain_huggingface import HuggingFaceEmbeddings
from ragas.run_config import RunConfig

run_config = RunConfig(
    max_workers=1,
    timeout=180,
    max_retries=3,
)

load_dotenv()

DATASET_PATH = Path("storage/app/ragas/ragas_dataset.json")
RESULTS_PATH = Path("storage/app/ragas/ragas_results.json")
BATCH_SIZE = 10
BATCH_DIR = Path("storage/app/ragas/batches")
BATCH_DIR.mkdir(parents=True, exist_ok=True)
REQUIRED_FIELDS = ["question", "answer", "ground_truth", "contexts"]

env_path = Path(__file__).parent / ".env"
print("ENV PATH:", env_path)

loaded = load_dotenv(env_path)
print(env_path.exists())
print("ENV LOADED:", loaded)

print("KEY:", os.getenv("GOOGLE_API_KEY"))

def load_dataset() -> list[dict]:
    if not DATASET_PATH.exists():
        raise FileNotFoundError(f"Dataset tidak ditemukan: {DATASET_PATH}")

    with open(DATASET_PATH, "r", encoding="utf-8") as f:
        data = json.load(f)

    print(f"Dataset dimuat: {DATASET_PATH} ({len(data)} item)")
    return data


def validate_dataset(data: list[dict]) -> None:
    errors = []

    for i, item in enumerate(data, start=1):
        for field in REQUIRED_FIELDS:
            if field not in item:
                errors.append(f"[Data #{i}] Field '{field}' tidak ditemukan.")
                continue
            if not item[field] and item[field] != 0:
                errors.append(f"[Data #{i}] Field '{field}' kosong.")

        contexts = item.get("contexts")
        if contexts is not None and not isinstance(contexts, list):
            errors.append(f"[Data #{i}] 'contexts' harus list, bukan {type(contexts).__name__}.")
        elif isinstance(contexts, list) and len(contexts) == 0:
            errors.append(f"[Data #{i}] 'contexts' tidak boleh kosong.")

    if errors:
        for err in errors:
            print(f"  - {err}")
        raise ValueError(f"Validasi gagal: {len(errors)} error ditemukan.")

    print(f"Validasi sukses: {len(data)} item valid.")


def preview_dataset(data: list[dict]) -> None:
    sample = data[0]
    print("\n--- Preview sample #0 ---")
    print(f"Question     : {sample['question']}")
    print(f"Ground Truth : {sample['ground_truth'][:200]}...")
    print(f"Answer       : {sample['answer'][:200]}...")
    print(f"Contexts     : {len(sample['contexts'])} item")


def convert_to_hf_dataset(data: list[dict]) -> Dataset:
    rows = [
        {
            "user_input": item["question"],
            "response": item["answer"],
            "reference": item["ground_truth"],
            "retrieved_contexts": item["contexts"],
        }
        for item in data
    ]

    hf_dataset = Dataset.from_list(rows)
    print(f"\nDataset dikonversi: {len(hf_dataset)} item, kolom: {hf_dataset.column_names}")
    return hf_dataset


def setup_llm():
    chat = ChatGoogleGenerativeAI(
        model="gemini-3.6-flash",
        google_api_key=os.getenv("GOOGLE_API_KEY"),
        temperature=0,
        max_output_tokens=2048,
        timeout=180,
    )
    print("MODEL : gemini-3.6-flash")
    print("MAX TOKENS :", 2048)
    resp = chat.invoke("Halo")

    print(type(resp))
    print(resp.content)
    print(resp.response_metadata)
    llm = LangchainLLMWrapper(chat)

    embeddings = LangchainEmbeddingsWrapper(
        HuggingFaceEmbeddings(
            model_name="sentence-transformers/all-MiniLM-L6-v2"
        )
    )

    return llm, embeddings

def run_evaluation(hf_dataset: Dataset, llm, embeddings, batch_no: int) -> dict:
    metrics = [
        faithfulness,
        answer_relevancy,
        context_precision,
        context_recall,
    ]

    print(f"\nMulai evaluasi RAGAS — {len(metrics)} metrik, {len(hf_dataset)} data...")
    start = time.time()
    try:
        results = evaluate(
            dataset=hf_dataset,
            metrics=metrics,
            llm=llm,
            embeddings=embeddings,
            run_config=run_config,
            raise_exceptions=False,
        )           
    except RateLimitError as e:
        print(f"Batch {batch_no} gagal")
        print(e)
        raise

    elapsed = time.time() - start
    print(f"Evaluasi selesai dalam {int(elapsed // 60)}m {int(elapsed % 60)}s")
    
    return results


def display_results(df):
    metric_cols = [
        "faithfulness",
        "answer_relevancy",
        "context_precision",
        "context_recall",
    ]

    print("\n===== HASIL EVALUASI =====")

    total = 0
    count = 0

    for col in metric_cols:

        if col not in df.columns:
            continue

        nilai = pd.to_numeric(df[col], errors="coerce").dropna()

        if nilai.empty:
            print(f"{col:<22}: NaN")
            continue

        rata = nilai.mean()

        print(f"{col:<22}: {rata*100:.2f}%")

        total += rata
        count += 1
    if count == 0:

            print("Tidak ada metric yang valid.")

            return
    avg = total / count

    print("-" * 40)
    print(f"Rata-rata : {avg*100:.2f}%")

    if avg >= 0.80:
        kategori = "SANGAT BAIK"
    elif avg >= 0.65:
        kategori = "BAIK"
    elif avg >= 0.50:
        kategori = "CUKUP"
    else:
        kategori = "KURANG"

    print("Kategori :", kategori)

def save_results_dataframe(df):

    RESULTS_PATH.parent.mkdir(
        parents=True,
        exist_ok=True,
    )

    df.to_json(
        RESULTS_PATH,
        orient="records",
        force_ascii=False,
        indent=2,
    )

    print(f"Hasil akhir disimpan ke {RESULTS_PATH}")

def save_batch_result(results, batch_no):

    df = results.to_pandas()

    path = BATCH_DIR / f"batch_{batch_no}.json"

    df.to_json(
    path,
    orient="records",
    force_ascii=False,
    indent=2,
)

    print(f"Batch {batch_no} disimpan.")
    
def load_all_batches():

    dfs = []

    for file in sorted(BATCH_DIR.glob("batch_*.json")):
        dfs.append(pd.read_json(file))

    if not dfs:
        return pd.DataFrame()

    return pd.concat(dfs, ignore_index=True)
    
def main():

    data = load_dataset()

    validate_dataset(data)

    preview_dataset(data)

    hf_dataset = convert_to_hf_dataset(data)

    llm, embeddings = setup_llm()

    total = len(hf_dataset)

    batch_no = get_next_batch()

    start_index = (batch_no - 1) * BATCH_SIZE

    for start in range(start_index, total, BATCH_SIZE):

        end = min(start + BATCH_SIZE, total)

        print("="*60)

        print(f"Batch {batch_no}")

        print(f"Data {start} - {end-1}")

        subset = hf_dataset.select(range(start, end))

        try:

            results = run_evaluation(
                subset,
                llm,
                embeddings,
                batch_no,
            )

            save_batch_result(
                results,
                batch_no,
            )
            batch_no += 1
        except RateLimitError:

            print("Kuota Gemini habis.")

            break
        except Exception as e:
            print(f"Batch {batch_no} gagal")
            print(e)
            
            batch_no += 1
            continue
        
    print("\nMenggabungkan batch...")

    df = load_all_batches()

    display_results(df)

    save_results_dataframe(df)

    print(f"Hasil gabungan disimpan di {RESULTS_PATH}")

def get_next_batch():

    files = sorted(BATCH_DIR.glob("batch_*.json"))

    if not files:
        return 1

    nomor = []

    for f in files:
        try:
            nomor.append(int(f.stem.split("_")[1]))
        except:
            pass

    return max(nomor) + 1


if __name__ == "__main__":
    main()