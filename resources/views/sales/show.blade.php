@extends('layouts.app', ['title' => 'Sale #' . $sale->id])

@section('page_title', 'Sale Details')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-secondary hover:text-primary transition-colors">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Back to Sales
    </a>

    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-accent-blue flex items-center justify-center">
                    <i data-lucide="receipt" class="w-7 h-7 text-primary"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-foreground">Sale #{{ $sale->id }}</h1>
                    <p class="text-sm text-secondary mt-1">{{ $sale->sale_date->format('F d, Y') }}</p>
                </div>
            </div>
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold
                {{ $sale->status === 'Completed' ? 'bg-success-light text-success-dark' : '' }}
                {{ $sale->status === 'Pending Finance' ? 'bg-warning-light text-warning-dark' : '' }}
                {{ $sale->status === 'Offer Rejected' ? 'bg-red-50 text-error' : '' }}
                {{ $sale->status === 'Negotiation' ? 'bg-accent-blue text-primary' : '' }}">
                {{ $sale->status }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
            <h2 class="text-base font-bold text-foreground mb-5 flex items-center gap-2">
                <i data-lucide="car" class="w-5 h-5 text-primary"></i>
                Vehicle
            </h2>
            <a href="{{ route('cars.show', $sale->car) }}" class="flex items-center gap-3 p-4 bg-[#F1F3F6] rounded-xl hover:bg-gray-200 transition-all">
                <div class="w-16 h-16 rounded-xl bg-card-grey flex items-center justify-center overflow-hidden shrink-0">
                    @if (is_array($sale->car->photos) && count($sale->car->photos) > 0)
                        <img src="{{ Storage::url($sale->car->photos[0]) }}" alt="" class="w-full h-full object-cover">
                    @else
                        <i data-lucide="car" class="w-7 h-7 text-secondary"></i>
                    @endif
                </div>
                <div>
                    <p class="font-bold text-foreground">{{ $sale->car->brand }} {{ $sale->car->model }}</p>
                    <p class="text-sm text-secondary">{{ $sale->car->year }} &middot; {{ $sale->car->stock_code }}</p>
                    <p class="text-xs text-secondary mt-0.5">{{ number_format($sale->car->mileage) }} km &middot; {{ $sale->car->transmission }}</p>
                </div>
            </a>
        </div>

        <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
            <h2 class="text-base font-bold text-foreground mb-5 flex items-center gap-2">
                <i data-lucide="user" class="w-5 h-5 text-primary"></i>
                Buyer Information
            </h2>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-sm font-bold text-primary shrink-0">
                        {{ substr($sale->buyer_name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-semibold text-foreground">{{ $sale->buyer_name }}</p>
                        @if ($sale->customer)
                            <a href="{{ route('customers.show', $sale->customer) }}" class="text-xs text-primary hover:underline">View customer profile</a>
                        @endif
                    </div>
                </div>
                @if ($sale->phone)
                    <div class="flex items-center gap-2 text-sm text-secondary">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                        <span>{{ $sale->phone }}</span>
                    </div>
                @endif
                @if ($sale->email)
                    <div class="flex items-center gap-2 text-sm text-secondary">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        <span>{{ $sale->email }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-5 flex items-center gap-2">
            <i data-lucide="dollar-sign" class="w-5 h-5 text-primary"></i>
            Financial Summary
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="p-4 bg-[#F1F3F6] rounded-xl">
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Sale Price</p>
                <p class="text-2xl font-extrabold text-foreground mt-1">${{ number_format($sale->price) }}</p>
            </div>
            <div class="p-4 bg-[#F1F3F6] rounded-xl">
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Sale Date</p>
                <p class="text-lg font-bold text-foreground mt-1">{{ $sale->sale_date->format('M d, Y') }}</p>
            </div>
            <div class="p-4 bg-[#F1F3F6] rounded-xl">
                <p class="text-xs font-semibold text-secondary uppercase tracking-wider">Status</p>
                <p class="text-lg font-bold text-foreground mt-1">{{ $sale->status }}</p>
            </div>
        </div>
    </div>

    @if ($sale->notes)
        <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
            <h2 class="text-base font-bold text-foreground mb-3 flex items-center gap-2">
                <i data-lucide="file-text" class="w-5 h-5 text-primary"></i>
                Notes
            </h2>
            <p class="text-sm text-foreground leading-relaxed">{{ $sale->notes }}</p>
        </div>
    @endif

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('sales.index') }}" class="px-6 py-3 bg-[#F1F3F6] text-foreground rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">Back</a>
    </div>
</div>
@endsection
