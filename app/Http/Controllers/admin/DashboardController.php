<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ChatSession;
use App\Models\Order;
use App\Models\Product;
use App\Services\Midtrans;
use App\Services\SalesReport;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // START Rekap penjualan
    public function index(Request $request, SalesReport $reports, Midtrans $midtrans)
    {
        $data = $request->validate([
            'period' => ['nullable', 'in:week,month,year'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'search' => ['nullable', 'string', 'max:100'],
            'mode' => ['nullable', 'in:store,sandbox'],
        ]);
        $period = $data['period'] ?? 'week';
        $mode = $data['mode'] ?? ($midtrans->sandboxActive() ? 'sandbox' : 'store');
        $paymentMode = $midtrans->configured() ? $midtrans->environment() : null;
        $timezone = new DateTimeZone('Asia/Jakarta');
        $today = new DateTimeImmutable('today', $timezone);
        $date = isset($data['date']) ? new DateTimeImmutable($data['date'], $timezone) : $today;
        $paymentRevision = Order::paymentRevision();
        $report = $reports->forPeriod($period, $date, $mode);
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'total_chats' => ChatSession::count(),
            'pending_orders' => Order::forSalesMode($mode)->whereNull('paid_at')
                ->where(fn ($query) => $query->whereNull('midtrans_status')->orWhereIn('midtrans_status', ['pending', 'authorize', 'challenge']))
                ->count(),
        ];

        $products = Product::with('category')
            ->when($data['search'] ?? null, fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'products', 'period', 'date', 'today', 'report', 'paymentRevision', 'mode', 'paymentMode'));
    }
    // END Rekap penjualan

    // START Riwayat konsultasi admin
    public function chatHistory()
    {
        $chats = ChatSession::latest()->paginate(20);
        return view('admin.chat-history', compact('chats'));
    }
    // END Riwayat konsultasi admin
}
