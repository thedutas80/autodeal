@extends('layouts.app', ['title' => 'Dashboard'])

@section('page_title', 'Dashboard')

@section('content')
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 lg:gap-6 mb-6 lg:mb-8">
        {{-- Total Cars --}}
        <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-accent-blue flex items-center justify-center">
                    <i data-lucide="warehouse" class="w-6 h-6 text-primary"></i>
                </div>
                <span class="text-xs font-medium text-success bg-success-light px-3 py-1 rounded-full">+12%</span>
            </div>
            <p class="text-[32px] font-extrabold text-foreground tracking-tight">{{ $totalCars }}</p>
            <p class="text-sm text-secondary mt-1">Total Cars</p>
        </div>

        {{-- Available --}}
        <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-success-light flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-6 h-6 text-success"></i>
                </div>
                <span class="text-xs font-medium text-success bg-success-light px-3 py-1 rounded-full">{{ $totalCars > 0 ? round(($available / max($totalCars, 1)) * 100) : 0 }}%</span>
            </div>
            <p class="text-[32px] font-extrabold text-foreground tracking-tight">{{ $available }}</p>
            <p class="text-sm text-secondary mt-1">Available</p>
        </div>

        {{-- Reserved --}}
        <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-warning-light flex items-center justify-center">
                    <i data-lucide="clock" class="w-6 h-6 text-warning-dark"></i>
                </div>
                <span class="text-xs font-medium text-warning-dark bg-warning-light px-3 py-1 rounded-full">Pending</span>
            </div>
            <p class="text-[32px] font-extrabold text-foreground tracking-tight">{{ $reserved }}</p>
            <p class="text-sm text-secondary mt-1">Reserved</p>
        </div>

        {{-- Sold This Month --}}
        <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-accent-sky flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-6 h-6 text-primary"></i>
                </div>
                <span class="text-xs font-medium text-success bg-success-light px-3 py-1 rounded-full">+15%</span>
            </div>
            <p class="text-[32px] font-extrabold text-foreground tracking-tight">{{ $soldThisMonth }}</p>
            <p class="text-sm text-secondary mt-1">Sold This Month</p>
        </div>

        {{-- Total Customers --}}
        <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-accent-teal flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-primary"></i>
                </div>
            </div>
            <p class="text-[32px] font-extrabold text-foreground tracking-tight">{{ $totalCustomers }}</p>
            <p class="text-sm text-secondary mt-1">Total Customers</p>
        </div>
    </div>

    {{-- Total Stock Value --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm mb-6 lg:mb-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-7 h-7 text-primary"></i>
                </div>
                <div>
                    <p class="text-[32px] font-extrabold text-foreground tracking-tight">${{ number_format($totalStockValue) }}</p>
                    <p class="text-sm text-secondary mt-1">Total Stock Value (Available & Reserved)</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Cars Table --}}
    <div class="bg-white rounded-3xl ring-1 ring-border shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-border flex items-center justify-between">
            <h2 class="text-base font-bold text-foreground">Recent Inventory</h2>
            <a href="{{ route('cars.index') }}" class="text-sm font-semibold text-primary hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold text-secondary uppercase tracking-wider">
                        <th class="px-6 py-4">Vehicle</th>
                        <th class="px-6 py-4">Stock Code</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse (\App\Models\Car::latest()->take(5)->get() as $car)

                        <tr class="hover:bg-[#F8F9FB] transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-card-grey flex items-center justify-center overflow-hidden shrink-0">
                                        @if (is_array($car->photos) && count($car->photos) > 0)
                                            <img src="{{ Storage::url($car->photos[0]) }}" alt="" class="w-full h-full object-cover">
                                        @else
                                            <i data-lucide="car" class="w-5 h-5 text-secondary"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-foreground">{{ $car->brand }} {{ $car->model }}</p>
                                        <p class="text-xs text-secondary">{{ $car->year }} &middot; {{ $car->transmission }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-medium text-foreground">{{ $car->stock_code }}</td>
                            <td class="px-6 py-4 font-semibold text-foreground">${{ number_format($car->price) }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $car->status === 'available' ? 'bg-success-light text-success-dark' : '' }}
                                    {{ $car->status === 'reserved' ? 'bg-warning-light text-warning-dark' : '' }}
                                    {{ $car->status === 'sold' ? 'bg-[#F1F3F6] text-secondary' : '' }}">
                                    <span class="w-1.5 h-1.5 rounded-full
                                        {{ $car->status === 'available' ? 'bg-success' : '' }}
                                        {{ $car->status === 'reserved' ? 'bg-warning-dark' : '' }}
                                        {{ $car->status === 'sold' ? 'bg-secondary' : '' }}">
                                    </span>
                                    {{ ucfirst($car->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-secondary">
                                <i data-lucide="car" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                                <p>No cars in inventory yet.</p>
                                <a href="{{ route('cars.create') }}" class="text-primary font-semibold text-sm hover:underline mt-1 inline-block">Add your first car</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Sales --}}
    <div class="bg-white rounded-3xl ring-1 ring-border shadow-sm overflow-hidden mt-6 lg:mt-8">
        <div class="px-6 py-5 border-b border-border flex items-center justify-between">
            <h2 class="text-base font-bold text-foreground">Recent Sales</h2>
            <a href="{{ route('sales.index') }}" class="text-sm font-semibold text-primary hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold text-secondary uppercase tracking-wider">
                        <th class="px-6 py-4">Vehicle</th>
                        <th class="px-6 py-4">Buyer</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Price</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($recentSales as $sale)
                        <tr class="hover:bg-[#F8F9FB] transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-card-grey flex items-center justify-center overflow-hidden shrink-0">
                                        @if (is_array($sale->car->photos) && count($sale->car->photos) > 0)
                                            <img src="{{ Storage::url($sale->car->photos[0]) }}" alt="" class="w-full h-full object-cover">
                                        @else
                                            <i data-lucide="car" class="w-5 h-5 text-secondary"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-foreground">{{ $sale->car->brand }} {{ $sale->car->model }}</p>
                                        <p class="text-xs text-secondary">{{ $sale->car->year }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-medium text-foreground">{{ $sale->buyer_name }}</td>
                            <td class="px-6 py-4 text-secondary">{{ $sale->sale_date->format('M d, Y') }}</td>
                            <td class="px-6 py-4 font-semibold text-foreground">${{ number_format($sale->price) }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $sale->status === 'Completed' ? 'bg-success-light text-success-dark' : '' }}
                                    {{ $sale->status === 'Pending Finance' ? 'bg-warning-light text-warning-dark' : '' }}
                                    {{ $sale->status === 'Offer Rejected' ? 'bg-red-50 text-error' : '' }}
                                    {{ $sale->status === 'Negotiation' ? 'bg-accent-blue text-primary' : '' }}">
                                    {{ $sale->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-secondary">
                                <i data-lucide="receipt" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                                <p>No sales yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
