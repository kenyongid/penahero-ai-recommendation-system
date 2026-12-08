<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // START Produk baru dan foto
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);

        // ─── Slug (unique) ───────────────────────────────────────────────
        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count++;
        }
        $data['slug'] = $slug;

        // ─── Occasions (comma-separated → array) ─────────────────────────
        $data['occasions'] = $request->filled('occasions')
            ? array_values(array_filter(array_map('trim', explode(',', $request->input('occasions')))))
            : [];

        // ─── Gambar ───────────────────────────────────────────────────────
        unset($data['image']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        // ─── Simpan ───────────────────────────────────────────────────────
        Product::create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }
    // END Produk baru dan foto

    // START Pengelolaan produk dan foto
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validateProduct($request);

        // ─── Slug ─────────────────────────────────────────────────────────
        $data['slug'] = Str::slug($data['name']);

        // ─── Occasions ────────────────────────────────────────────────────
        $data['occasions'] = $request->filled('occasions')
            ? array_values(array_filter(array_map('trim', explode(',', $request->input('occasions')))))
            : [];


        unset($data['image']);
        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage sebelum simpan yang baru
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // Hapus gambar dari storage saat produk dihapus
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    // ─── Validasi terpusat ────────────────────────────────────────────────
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'fragrance_family' => 'required|string|max:100',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'philosophy' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'notes_top' => 'nullable|string|max:200',
            'notes_mid' => 'nullable|string|max:200',
            'notes_base' => 'nullable|string|max:200',
            'occasions' => 'nullable|string',
            'status' => 'required|in:active,draft',
        ]);
    }
    // END Pengelolaan produk dan foto
}
