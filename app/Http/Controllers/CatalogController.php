<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // START Filter katalog
    public function index(Request $request)
    {
        $query = Product::with('category')->where('status', 'active');

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('fragrance_family', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $activeFilter = $request->input('filter', 'Semua');
        $familyFilters = ['Fresh', 'Sweet', 'Woody', 'Oriental', 'Floral'];

        if ($activeFilter !== 'Semua' && in_array($activeFilter, $familyFilters)) {
            $query->where('fragrance_family', 'like', "%{$activeFilter}%");
        }

        $products = $query->paginate(9)->withQueryString();
        $categories = Category::all();

        return view('catalog', compact('products', 'categories', 'activeFilter'));
    }
    // END Filter katalog
}
