@extends('layouts.app', ['title' => 'Sales'])

@section('page_title', 'Sales')

@section('content')
<div class="bg-white rounded-3xl ring-1 ring-border shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-border">
        <p class="text-sm text-secondary">{{ $sales->count() }} total sales</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs font-semibold text-secondary uppercase tracking-wider bg-[#F8F9FB]">
                    <th class="px-6 py-4">Vehicle</th>
                    <th class="px-6 py-4">Buyer</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Price</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($sales as $sale)
                    <tr class="hover:bg-[#F8F9FB] transition-colors">
                        <td class="px-6 py-4">
                            <a href="{{ route('cars.show', $sale->car) }}" class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-card-grey flex items-center justify-center overflow-hidden shrink-0">
                                    @if (is_array($sale->car->photos) && count($sale->car->photos) > 0)
                                        <img src="{{ Storage::url($sale->car->photos[0]) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <i data-lucide="car" class="w-5 h-5 text-secondary"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-semibold text-foreground">{{ $sale->car->brand }} {{ $sale->car->model }}</p>
                                    <p class="text-xs text-secondary">{{ $sale->car->year }} &middot; {{ $sale->car->stock_code }}</p>
                                </div>
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-xs font-bold text-primary shrink-0">
                                    {{ substr($sale->buyer_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-foreground">{{ $sale->buyer_name }}</p>
                                    @if ($sale->customer)
                                        <p class="text-xs text-secondary">Existing customer</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-secondary">{{ $sale->sale_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 font-bold text-foreground">${{ number_format($sale->price) }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ $sale->status === 'Completed' ? 'bg-success-light text-success-dark' : '' }}
                                {{ $sale->status === 'Pending Finance' ? 'bg-warning-light text-warning-dark' : '' }}
                                {{ $sale->status === 'Offer Rejected' ? 'bg-red-50 text-error' : '' }}
                                {{ $sale->status === 'Negotiation' ? 'bg-accent-blue text-primary' : '' }}">
                                {{ $sale->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('sales.show', $sale) }}" class="p-2 rounded-lg text-secondary hover:text-primary hover:bg-accent-blue transition-all" title="View">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-secondary">
                            <i data-lucide="receipt" class="w-12 h-12 mx-auto mb-3 opacity-30"></i>
                            <p class="text-base font-semibold text-foreground mb-1">No sales yet</p>
                            <p class="text-sm">Record your first sale to get started.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
