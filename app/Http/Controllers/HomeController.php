<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | HERO SECTION
        |--------------------------------------------------------------------------
        */

        $heroCollection = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(5)
            ->get();

        $heroProduct = $heroCollection->first();

        $heroCards = $heroCollection
            ->skip(1)
            ->values();

        /*
        |--------------------------------------------------------------------------
        | COLLECTION
        |--------------------------------------------------------------------------
        */

        $prayerProducts = Product::with('category')
            ->whereHas('category', fn($q) => $q->where('name', 'Prayer Edition'))
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        $signatureProducts = Product::with('category')
            ->whereHas('category', fn($q) => $q->where('name', 'Signature'))
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        $noseProducts = Product::with('category')
            ->whereHas('category', fn($q) => $q->where('name', 'Nose Never Lie'))
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | ABOUT SECTION
        |--------------------------------------------------------------------------
        */

        $aboutPrayer = Product::with('category')
            ->whereHas('category', fn($q) => $q->where('name', 'Prayer Edition'))
            ->where('status', 'active')
            ->latest()
            ->first();

        $aboutSignature = Product::with('category')
            ->whereHas('category', fn($q) => $q->where('name', 'Signature'))
            ->where('status', 'active')
            ->latest()
            ->first();

        $aboutNoseNeverLie = Product::with('category')
            ->whereHas('category', fn($q) => $q->where('name', 'Nose Never Lie'))
            ->where('status', 'active')
            ->latest()
            ->first();

        /*
        |--------------------------------------------------------------------------
        | BEST SELLER
        |--------------------------------------------------------------------------
        |
        */

        $bestSellerProducts = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | NEW ARRIVAL
        |--------------------------------------------------------------------------
        */

        $newArrivalProducts = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | NEW ARRIVAL
        |--------------------------------------------------------------------------
        */
        $aiRecommendation = Product::with('category')
            ->where('status', 'active')
            ->inRandomOrder()
            ->first();

        /*
        |--------------------------------------------------------------------------
        | RANDOM PRODUCT
        |--------------------------------------------------------------------------
        |
        */

        $recommendedProducts = Product::with('category')
            ->where('status', 'active')
            ->inRandomOrder()
            ->take(4)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | BRAND STATS
        |--------------------------------------------------------------------------
        */

        $stats = [

            'total_products' => Product::count(),

            'total_collections' => Category::count(),

            'years' => now()->year - 2022,

        ];

        return view('home', compact(

            'heroProduct',
            'heroCards',

            'prayerProducts',
            'signatureProducts',
            'noseProducts',

            'aboutPrayer',
            'aboutSignature',
            'aboutNoseNeverLie',
            'bestSellerProducts',
            'newArrivalProducts',
            'recommendedProducts',
            'aiRecommendation',

            'stats'

        ));
    }
}