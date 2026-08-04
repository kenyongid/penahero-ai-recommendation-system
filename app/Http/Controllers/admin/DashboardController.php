<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ChatSession;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products'  => Product::count(),
            'total_categories'=> Category::count(),
            'total_chats'     => ChatSession::count(),
        ];

        $products = Product::with('category')->latest()->paginate(10);

        return view('admin.dashboard', compact('stats', 'products'));
    }

    public function chatHistory()
    {
        $chats = ChatSession::latest()->paginate(20);
        return view('admin.chat-history', compact('chats'));
    }
}
