<?php

namespace App\Http\Controllers;

use App\Models\Laundry;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display dashboard untuk klien.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect('/admin/dashboard');
        }

        // Dashboard Klien
        $recentOrder = Laundry::where('user_id', $user->id)
            ->latest('tanggal_order')
            ->first();

        $totalOrders = Laundry::where('user_id', $user->id)->count();
        $ongoingOrders = Laundry::where('user_id', $user->id)
            ->whereIn('status', ['menunggu', 'proses'])
            ->count();

        return view('dashboard.klien', [
            'recentOrder' => $recentOrder,
            'totalOrders' => $totalOrders,
            'ongoingOrders' => $ongoingOrders,
        ]);
    }

    /**
     * Display dashboard untuk admin.
     */
    public function adminDashboard()
    {
        $totalRevenue = Laundry::where('status', 'diambil')->sum('harga');
        $activeOrders = Laundry::whereIn('status', ['menunggu', 'proses'])->count();
        $completedToday = Laundry::where('status', 'selesai')
            ->whereDate('tanggal_selesai', today())
            ->count();
        $totalClients = User::where('role', 'klien')->count();

        return view('dashboard.admin', [
            'totalRevenue' => $totalRevenue,
            'activeOrders' => $activeOrders,
            'completedToday' => $completedToday,
            'totalClients' => $totalClients,
        ]);
    }
}
