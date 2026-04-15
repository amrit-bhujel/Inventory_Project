<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Booking;
use App\Models\User;
use App\Models\Worker;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function getStatistics()
    {
        $totalSales = Order::where('status', 'paid')->sum('final_amount');
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $totalWorkers = Worker::count();
        $totalBookings = Booking::count();
        
        $lowStockProducts = Product::where('stock_quantity', '<', 5)->get();

        $bookingStats = Booking::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return response()->json([
            'success' => true,
            'message' => 'Admin statistics fetched.',
            'data' => [
                'total_sales' => round($totalSales, 2),
                'total_orders' => $totalOrders,
                'total_users' => $totalUsers,
                'total_workers' => $totalWorkers,
                'total_bookings' => $totalBookings,
                'low_stock_products' => $lowStockProducts,
                'booking_stats' => $bookingStats
            ]
        ]);
    }
}
