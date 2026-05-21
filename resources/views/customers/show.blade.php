@extends('layouts.app', ['title' => $customer->name])

@section('page_title', $customer->name)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <a href="{{ route('customers.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-secondary hover:text-primary transition-colors">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Back to Customers
    </a>

    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-primary/10 flex items-center justify-center text-2xl font-bold text-primary shrink-0">
                    {{ substr($customer->name, 0, 1) }}
                </div>
                <div>
                    <h1 class="text-xl font-bold text-foreground">{{ $customer->name }}</h1>
                    <p class="text-sm text-secondary mt-1">Customer since {{ $customer->created_at->format('M d, Y') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('customers.edit', $customer) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-hover transition-all shadow-sm">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                    Edit
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-6 pt-6 border-t border-border">
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Email</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ $customer->email ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Phone</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ $customer->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Address</p>
                <p class="text-sm font-semibold text-foreground mt-1">{{ $customer->address ?? '—' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="receipt" class="w-5 h-5 text-primary"></i>
            Purchase History
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs font-semibold text-secondary uppercase tracking-wider">
                        <th class="px-4 py-3">Vehicle</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Price</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($customer->sales as $sale)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('cars.show', $sale->car) }}" class="flex items-center gap-2 hover:text-primary transition-colors">
                                    <div class="w-8 h-8 rounded-lg bg-card-grey flex items-center justify-center overflow-hidden shrink-0">
                                        @if (is_array($sale->car->photos) && count($sale->car->photos) > 0)
                                            <img src="{{ Storage::url($sale->car->photos[0]) }}" alt="" class="w-full h-full object-cover">
                                        @else
                                            <i data-lucide="car" class="w-4 h-4 text-secondary"></i>
                                        @endif
                                    </div>
                                    <span class="font-medium text-foreground">{{ $sale->car->brand }} {{ $sale->car->model }}</span>
                                </a>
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
                                <p class="text-sm">No purchases yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
