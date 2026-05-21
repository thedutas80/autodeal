@extends('layouts.app', ['title' => $car->brand . ' ' . $car->model])

@section('page_title', $car->brand . ' ' . $car->model)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    {{-- Back --}}
    <a href="{{ route('cars.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-secondary hover:text-primary transition-colors">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Back to Inventory
    </a>

    {{-- Hero Image --}}
    <div class="relative rounded-3xl overflow-hidden bg-white ring-1 ring-border shadow-sm group">
        <div class="aspect-[21/9] overflow-hidden">
            @if (is_array($car->photos) && count($car->photos) > 0)
                <img src="{{ Storage::url($car->photos[0]) }}" alt="{{ $car->brand }} {{ $car->model }}"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            @else
                <div class="w-full h-full bg-card-grey flex items-center justify-center">
                    <i data-lucide="car" class="w-16 h-16 text-secondary/30"></i>
                </div>
            @endif
        </div>
        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-6">
            <div class="flex flex-wrap items-center gap-3 mb-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                    {{ $car->status === 'available' ? 'bg-success text-white' : '' }}
                    {{ $car->status === 'reserved' ? 'bg-warning-dark text-white' : '' }}
                    {{ $car->status === 'sold' ? 'bg-secondary text-white' : '' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                    {{ ucfirst($car->status) }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                    {{ $car->condition === 'Brand New' ? 'bg-success-light text-success-dark' : '' }}
                    {{ $car->condition === 'Certified Pre-Owned' ? 'bg-accent-blue text-primary' : '' }}
                    {{ $car->condition === 'Used' ? 'bg-warning-light text-warning-dark' : '' }}
                    {{ $car->condition === 'Excellent' ? 'bg-accent-teal text-teal-800' : '' }}
                    {{ $car->condition === 'Good' ? 'bg-[#F1F3F6] text-secondary' : '' }}">
                    {{ $car->condition }}
                </span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-white">{{ $car->brand }} {{ $car->model }}</h1>
            <p class="text-xl font-bold text-white/90 mt-1">${{ number_format($car->price) }}</p>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('cars.edit', $car) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-hover transition-all shadow-sm">
            <i data-lucide="pencil" class="w-4 h-4"></i>
            Edit
        </a>
        <button type="button" onclick="openDeleteModal()" class="inline-flex items-center gap-2 px-5 py-2.5 bg-error/10 text-error rounded-xl text-sm font-semibold hover:bg-error/20 transition-all">
            <i data-lucide="trash-2" class="w-4 h-4"></i>
            Delete
        </button>
    </div>

    {{-- Specifications --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="info" class="w-5 h-5 text-primary"></i>
            Vehicle Specifications
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Stock Code</p>
                <p class="text-sm font-semibold text-foreground mt-1 font-mono">{{ $car->stock_code }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Brand</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ $car->brand }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Model</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ $car->model }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Year</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ $car->year }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Price</p>
                <p class="text-sm font-semibold text-foreground mt-1">${{ number_format($car->price) }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Mileage</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ number_format($car->mileage) }} km</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Color</p>
                <p class="text-sm font-semibold text-foreground mt-1 flex items-center gap-2">
                    <span class="w-4 h-4 rounded-full ring-1 ring-border inline-block" style="background: {{ $car->color }}"></span>
                    {{ $car->color }}
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Transmission</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ $car->transmission }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Fuel Type</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ $car->fuel_type }}</p>
            </div>
            @if ($car->engine_cc)
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Engine</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ number_format($car->engine_cc) }} cc</p>
            </div>
            @endif
            @if ($car->plate_number)
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">License Plate</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ $car->plate_number }}</p>
            </div>
            @endif
            @if ($car->vin)
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">VIN</p>
                <p class="text-sm font-semibold text-foreground mt-1 font-mono text-[11px]">{{ $car->vin }}</p>
            </div>
            @endif
        </div>
        @if ($car->description)
            <div class="mt-6 pt-6 border-t border-border">
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider mb-2">Description</p>
                <p class="text-sm text-foreground leading-relaxed">{{ $car->description }}</p>
            </div>
        @endif
    </div>

    {{-- Sales History --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-base font-bold text-foreground flex items-center gap-2">
                <i data-lucide="clock" class="w-5 h-5 text-primary"></i>
                Sales History
            </h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold text-secondary uppercase tracking-wider">
                        <th class="px-4 py-3">Buyer</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($car->sales as $sale)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-xs font-bold text-primary">
                                        {{ substr($sale->buyer_name, 0, 1) }}
                                    </div>
                                    <span class="font-medium text-foreground">{{ $sale->buyer_name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-secondary">{{ $sale->sale_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3 font-semibold text-foreground">${{ number_format($sale->price) }}</td>
                            <td class="px-4 py-3">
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
                            <td colspan="4" class="px-4 py-8 text-center text-secondary">
                                <i data-lucide="receipt" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                                <p class="text-sm">No sales history yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="deleteModal" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-sm flex items-center justify-center hidden">
    <div class="bg-white rounded-3xl p-8 max-w-sm w-full mx-4 shadow-2xl">
        <div class="w-14 h-14 rounded-full bg-error/10 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="alert-triangle" class="w-7 h-7 text-error"></i>
        </div>
        <h3 class="text-lg font-bold text-foreground text-center mb-2">Delete Vehicle</h3>
        <p class="text-sm text-secondary text-center mb-6">Are you sure you want to delete this vehicle? This action cannot be undone.</p>
        <div class="flex gap-3">
            <button type="button" onclick="closeDeleteModal()" class="flex-1 px-4 py-3 bg-[#F1F3F6] text-foreground rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">Cancel</button>
            <form action="{{ route('cars.destroy', $car) }}" method="POST" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-3 bg-error text-white rounded-xl text-sm font-semibold hover:bg-red-700 transition-all">Delete</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openDeleteModal() {
        document.getElementById('deleteModal').classList.remove('hidden');
    }
    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeDeleteModal();
    });
</script>
@endpush
@endsection
