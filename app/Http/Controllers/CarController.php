<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::latest()->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        $stockCode = 'STK-' . strtoupper(Str::random(6));
        return view('cars.create', compact('stockCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'stock_code' => 'required|string|unique:cars,stock_code',
            'brand' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer|min:1900|max:' . (now()->year + 1),
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'color' => 'required|string',
            'transmission' => 'required|string',
            'fuel_type' => 'required|string',
            'engine_cc' => 'nullable|integer|min:0',
            'plate_number' => 'nullable|string',
            'condition' => 'required|string',
            'vin' => 'nullable|string',
            'description' => 'nullable|string',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        if ($request->hasFile('photos')) {
            $paths = [];
            foreach ($request->file('photos') as $photo) {
                $paths[] = $photo->store('cars', 'public');
            }
            $validated['photos'] = $paths;
        }

        Car::create($validated);

        return redirect()->route('cars.index')
            ->with('success', 'Car added successfully.');
    }

    public function show(Car $car)
    {
        $car->load('sales');
        return view('cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'stock_code' => 'required|string|unique:cars,stock_code,' . $car->id,
            'brand' => 'required|string',
            'model' => 'required|string',
            'year' => 'required|integer|min:1900|max:' . (now()->year + 1),
            'price' => 'required|numeric|min:0',
            'mileage' => 'required|integer|min:0',
            'color' => 'required|string',
            'transmission' => 'required|string',
            'fuel_type' => 'required|string',
            'engine_cc' => 'nullable|integer|min:0',
            'plate_number' => 'nullable|string',
            'condition' => 'required|string',
            'vin' => 'nullable|string',
            'description' => 'nullable|string',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'status' => 'required|string',
        ]);

        if ($request->hasFile('photos')) {
            foreach (is_array($car->photos) ? $car->photos : [] as $old) {
                Storage::disk('public')->delete($old);
            }
            $paths = [];
            foreach ($request->file('photos') as $photo) {
                $paths[] = $photo->store('cars', 'public');
            }
            $validated['photos'] = $paths;
        }

        $car->update($validated);

        return redirect()->route('cars.show', $car)
            ->with('success', 'Car updated successfully.');
    }

    public function destroy(Car $car)
    {
        foreach (is_array($car->photos) ? $car->photos : [] as $photo) {
            Storage::disk('public')->delete($photo);
        }
        $car->delete();
        return redirect()->route('cars.index')
            ->with('success', 'Car deleted successfully.');
    }

    public function search(Request $request)
    {
        $query = Car::query();

        if ($request->filled('brand')) {
            $query->where('brand', 'like', '%' . $request->brand . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('stock_code', 'like', "%{$q}%")
                    ->orWhere('brand', 'like', "%{$q}%")
                    ->orWhere('model', 'like', "%{$q}%");
            });
        }

        $cars = $query->latest()->get();
        return view('cars.index', compact('cars'));
    }
}
