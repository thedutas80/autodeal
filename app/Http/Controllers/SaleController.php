<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Sale;
use App\Models\Customer;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('car', 'customer')->latest()->get();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $cars = Car::where('status', '!=', 'sold')->latest()->get();
        $customers = Customer::latest()->get();
        return view('sales.create', compact('cars', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'customer_id' => 'nullable|exists:customers,id',
            'buyer_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'sale_date' => 'required|date',
            'price' => 'required|numeric|min:0',
            'status' => 'required|string|in:Pending Finance,Completed,Negotiation,Offer Rejected',
            'notes' => 'nullable|string',
        ]);

        Sale::create($validated);

        Car::where('id', $validated['car_id'])->update(['status' => 'sold']);

        return redirect()->route('sales.index')
            ->with('success', 'Sale recorded successfully.');
    }

    public function show(Sale $sale)
    {
        $sale->load('car', 'customer');
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $cars = Car::latest()->get();
        $customers = Customer::latest()->get();
        return view('sales.edit', compact('sale', 'cars', 'customers'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'customer_id' => 'nullable|exists:customers,id',
            'buyer_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'sale_date' => 'required|date',
            'price' => 'required|numeric|min:0',
            'status' => 'required|string|in:Pending Finance,Completed,Negotiation,Offer Rejected',
            'notes' => 'nullable|string',
        ]);

        $sale->update($validated);

        return redirect()->route('sales.show', $sale)
            ->with('success', 'Sale updated successfully.');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return redirect()->route('sales.index')
            ->with('success', 'Sale deleted successfully.');
    }
}
