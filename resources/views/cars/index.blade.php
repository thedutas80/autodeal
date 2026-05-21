@extends('layouts.app', ['title' => 'Inventory'])

@section('page_title', 'Inventory')

@section('content')
<div class="bg-white rounded-3xl ring-1 ring-border shadow-sm overflow-hidden">
    {{-- Filters --}}
    <div class="px-6 py-5 border-b border-border flex flex-col sm:flex-row sm:items-center gap-4">
        <form action="{{ route('cars.search') }}" method="GET" class="flex-1 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-secondary"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by stock code, brand, model..."
                    class="w-full pl-10 pr-4 py-2.5 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all duration-300">
            </div>
            <select name="brand" onchange="this.form.submit()"
                class="px-4 py-2.5 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                <option value="">All Brands</option>
                @foreach (['Toyota', 'Honda', 'BMW', 'Mercedes', 'Audi', 'Ford', 'Tesla', 'Porsche', 'Mitsubishi', 'Suzuki', 'Daihatsu'] as $brand)
                    <option value="{{ $brand }}" {{ request('brand') === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                @endforeach
            </select>
            @if (request()->anyFilled(['q', 'brand', 'status']))
                <a href="{{ route('cars.index') }}" class="px-4 py-2.5 text-sm font-semibold text-primary hover:underline self-center">Clear</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs font-semibold text-secondary uppercase tracking-wider bg-[#F8F9FB]">
                    <th class="px-6 py-4">Vehicle</th>
                    <th class="px-6 py-4">Stock Code</th>
                    <th class="px-6 py-4">Details</th>
                    <th class="px-6 py-4">Price &amp; Condition</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($cars as $car)
                    <tr class="hover:bg-[#F8F9FB] transition-colors">
                        <td class="px-6 py-4">
                            <a href="{{ route('cars.show', $car) }}" class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-card-grey flex items-center justify-center overflow-hidden shrink-0">
                                    @if (is_array($car->photos) && count($car->photos) > 0)
                                        <img src="{{ Storage::url($car->photos[0]) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <i data-lucide="car" class="w-6 h-6 text-secondary"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-foreground">{{ $car->brand }} {{ $car->model }}</p>
                                    <p class="text-xs text-secondary">{{ $car->year }}
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-accent-blue text-primary ml-1">{{ $car->transmission }}</span>
                                    </p>
                                </div>
                            </a>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs font-medium text-foreground">{{ $car->stock_code }}</td>
                        <td class="px-6 py-4">
                            <p class="text-foreground">{{ number_format($car->mileage) }} km</p>
                            <p class="text-xs text-secondary">{{ $car->color }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-bold text-foreground">${{ number_format($car->price) }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold mt-1
                                {{ $car->condition === 'new' || $car->condition === 'Brand New' ? 'bg-success-light text-success-dark' : '' }}
                                {{ $car->condition === 'used' || $car->condition === 'Used' ? 'bg-warning-light text-warning-dark' : '' }}
                                {{ $car->condition === 'excellent' || $car->condition === 'Certified Pre-Owned' ? 'bg-accent-blue text-primary' : '' }}">
                                {{ $car->condition }}
                            </span>
                        </td>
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
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('cars.show', $car) }}" class="p-2 rounded-lg text-secondary hover:text-primary hover:bg-accent-blue transition-all" title="View">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('cars.edit', $car) }}" class="p-2 rounded-lg text-secondary hover:text-primary hover:bg-accent-blue transition-all" title="Edit">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-secondary">
                            <i data-lucide="warehouse" class="w-12 h-12 mx-auto mb-3 opacity-30"></i>
                            <p class="text-base font-semibold text-foreground mb-1">No vehicles found</p>
                            <p class="text-sm">Get started by adding your first car to inventory.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($cars instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="px-6 py-4 border-t border-border">
            {{ $cars->links() }}
        </div>
    @endif
</div>
@endsection
