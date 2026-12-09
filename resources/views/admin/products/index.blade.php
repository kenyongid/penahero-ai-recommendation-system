@extends('layouts.admin')
@section('title', 'Manajemen Produk — Penahero Admin')

@section('content')

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="admin-list-heading">
            <div>
                <h1 class="font-serif text-2xl font-semibold text-[#064E3B]">Manajemen Produk</h1>
                <p class="text-sm text-gray-400 mt-1">{{ $products->total() }} produk terdaftar</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="report-button">
                + Tambah Produk
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full admin-record-table" role="table" aria-label="Daftar produk">
                <thead role="rowgroup">
                    <tr class="bg-gray-50 text-left" role="row">
                        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Produk</th>
                        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Koleksi</th>
                        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Fragrance Family
                        </th>
                        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Harga</th>
                        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Status</th>
                        <th class="px-6 py-3.5 text-xs font-medium uppercase tracking-wider text-gray-400">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50" role="rowgroup">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50/50 transition-colors admin-record" role="row">
                            <td class="px-6 py-4 admin-record-full" role="cell">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-14 h-16 rounded-xl overflow-hidden bg-gray-100 border border-gray-100 flex-shrink-0">

                                        @if($imageUrl = $product->publicImageUrl())
                                            <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="flex h-full items-center justify-center text-center text-xs text-gray-500">Tanpa foto</span>
                                        @endif

                                    </div>

                                    <div>

                                        <div class="font-serif text-lg font-semibold text-[#064E3B]">
                                            {{ $product->name }}
                                        </div>

                                        <div class="text-xs text-gray-400 mt-1 max-w-xs line-clamp-2">
                                            {{ $product->description }}
                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600" role="cell">
                                <span class="admin-record-label" aria-hidden="true">Koleksi</span>
                                {{ $product->category->name }}
                            </td>

                            <td class="px-6 py-4" role="cell">
                                <span class="admin-record-label" aria-hidden="true">Karakter aroma</span>
                                <span class="px-3 py-1 rounded-full text-xs bg-emerald-50 text-[#0F766E]">
                                    {{ $product->fragrance_family }}
                                </span>
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-700" role="cell">
                                <span class="admin-record-label" aria-hidden="true">Harga</span>
                                {{ $product->formattedPrice() }}
                            </td>

                            <td class="px-6 py-4" role="cell">
                                <span class="admin-record-label" aria-hidden="true">Status</span>

                                @if($product->status == 'active')
                                    <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                        ● Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-500">
                                        ○ Draft
                                    </span>
                                @endif

                            </td>

                            <td class="px-6 py-4 admin-record-full admin-record-actions" role="cell">

                                <div class="flex justify-end gap-2">

                                    <a href="{{ route('admin.products.edit', $product) }}"
                                        class="px-4 py-2 rounded-full border border-gray-200 text-sm hover:border-[#0F766E] hover:text-[#0F766E] transition">
                                        Edit
                                    </a>

                                    {{-- START Form hapus produk --}}
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                        onsubmit="return confirm('Hapus produk ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="px-4 py-2 rounded-full border border-red-200 text-red-600 hover:bg-red-50 transition">
                                            Hapus
                                        </button>

                                    </form>
                                    {{-- END Form hapus produk --}}

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="py-20 text-center">

                                <div class="text-5xl mb-4">
                                    🌿
                                </div>

                                <h3 class="font-serif text-2xl text-[#064E3B] mb-2">
                                    Belum Ada Produk
                                </h3>

                                <p class="text-gray-400 mb-5">
                                    Tambahkan parfum pertama untuk memulai katalog Penahero.
                                </p>

                                <a href="{{ route('admin.products.create') }}"
                                    class="inline-flex px-5 py-3 bg-[#0F766E] text-white rounded-full">
                                    Tambah Produk
                                </a>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="px-6 py-4 border-t border-gray-100">
            {{ $products->links() }}
        </div>

    </div>

@endsection
