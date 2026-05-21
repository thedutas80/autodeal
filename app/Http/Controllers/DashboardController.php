<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Customer;
use App\Models\Sale;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCars = Car::count();
        $available = Car::where('status', 'available')->count();
        $reserved = Car::where('status', 'reserved')->count();
        $soldThisMonth = Car::where('status', 'sold')
            ->whereMonth('updated_at', now()->month)
            ->count();
        $totalStockValue = Car::where('status', '!=', 'sold')->sum('price');
        $totalCustomers = Customer::count();
        $recentSales = Sale::with('car')->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalCars', 'available', 'reserved',
            'soldThisMonth', 'totalStockValue',
            'totalCustomers', 'recentSales'
        ));
    }
}
