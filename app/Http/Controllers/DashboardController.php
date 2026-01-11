<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\ServiceOrder;
use App\Models\Invoice;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVehicles = Vehicle::count();
        $totalServices = ServiceOrder::count();
        $completedServices = ServiceOrder::where('status', 'completed')->count();
        $pendingServices = ServiceOrder::where('status', 'pending')->count();

        $recentServices = ServiceOrder::with('vehicle')->latest()->limit(10)->get();
        $recentInvoices = Invoice::latest()->limit(5)->get();

        $totalRevenue = Invoice::where('status', 'paid')->sum('total');
        $unpaidInvoices = Invoice::whereIn('status', ['issued', 'overdue'])->sum('total');

        return view('dashboard', [
            'totalVehicles' => $totalVehicles,
            'totalServices' => $totalServices,
            'completedServices' => $completedServices,
            'pendingServices' => $pendingServices,
            'recentServices' => $recentServices,
            'recentInvoices' => $recentInvoices,
            'totalRevenue' => $totalRevenue,
            'unpaidInvoices' => $unpaidInvoices,
        ]);
    }
}
