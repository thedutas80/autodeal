@extends('layouts.app', ['title' => 'New Sale'])

@section('page_title', 'New Sale')

@section('content')
<form method="POST" action="{{ route('sales.store') }}" class="max-w-4xl mx-auto space-y-6">
    @csrf

    {{-- Vehicle Selection --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm" x-data="{ selectedCar: {{ old('car_id') ?: 'null' }} }">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="car" class="w-5 h-5 text-primary"></i>
            Select Vehicle
        </h2>
        <input type="hidden" name="car_id" :value="selectedCar">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($cars as $car)
                <button type="button" onclick="selectCar({{ $car->id }})"
                    id="car-card-{{ $car->id }}"
                    class="relative text-left w-full p-4 rounded-2xl ring-1 ring-border bg-[#F1F3F6] hover:ring-2 hover:ring-primary transition-all cursor-pointer group
                    {{ old('car_id') == $car->id ? 'ring-2 ring-primary bg-accent-blue' : '' }}">
                    <div class="aspect-[16/10] rounded-xl overflow-hidden bg-white mb-3">
                        @if (is_array($car->photos) && count($car->photos) > 0)
                            <img src="{{ Storage::url($car->photos[0]) }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i data-lucide="car" class="w-8 h-8 text-secondary/40"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-bold text-foreground truncate">{{ $car->brand }} {{ $car->model }}</p>
                            <p class="text-xs text-secondary mt-0.5">{{ $car->year }} &middot; {{ $car->stock_code }}</p>
                            <p class="text-xs text-secondary">{{ number_format($car->mileage) }} km &middot; {{ $car->transmission }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="font-bold text-foreground">${{ number_format($car->price) }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold mt-1
                                {{ $car->condition === 'Brand New' ? 'bg-success-light text-success-dark' : 'bg-warning-light text-warning-dark' }}">
                                {{ $car->condition === 'Brand New' ? 'New' : $car->condition }}
                            </span>
                        </div>
                    </div>
                    <div id="check-{{ $car->id }}" class="absolute top-3 right-3 w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center shadow-lg {{ old('car_id') == $car->id ? '' : 'hidden' }}">
                        <i data-lucide="check" class="w-4 h-4"></i>
                    </div>
                </button>
            @endforeach
        </div>
        @error('car_id') <p class="text-xs text-error mt-3">{{ $message }}</p> @enderror
    </div>

    {{-- Buyer Information --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="user" class="w-5 h-5 text-primary"></i>
            Buyer Information
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="relative md:col-span-2">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Select Existing Customer</label>
                <select name="customer_id" id="customerSelect" onchange="fillCustomerData()"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all appearance-none cursor-pointer">
                    <option value="">-- New Customer --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}"
                            data-name="{{ $customer->name }}"
                            data-phone="{{ $customer->phone }}"
                            data-email="{{ $customer->email }}"
                            {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }} @if($customer->phone) - {{ $customer->phone }} @endif
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-secondary mt-1.5">Select a customer to auto-fill their details below, or leave as is for a new customer.</p>
            </div>

            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Buyer Name *</label>
                <div class="relative">
                    <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-secondary"></i>
                    <input type="text" name="buyer_name" id="buyerName" value="{{ old('buyer_name') }}" required placeholder="Full name"
                        class="w-full pl-11 pr-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                </div>
                @error('buyer_name') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Phone</label>
                <div class="relative">
                    <i data-lucide="phone" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-secondary"></i>
                    <input type="text" name="phone" id="buyerPhone" value="{{ old('phone') }}" placeholder="Phone number"
                        class="w-full pl-11 pr-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                </div>
            </div>

            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Email</label>
                <div class="relative">
                    <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-secondary"></i>
                    <input type="email" name="email" id="buyerEmail" value="{{ old('email') }}" placeholder="Email address"
                        class="w-full pl-11 pr-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                </div>
            </div>
        </div>
    </div>

    {{-- Sale Details --}}
    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="receipt" class="w-5 h-5 text-primary"></i>
            Sale Details
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Sale Date *</label>
                <div class="relative">
                    <i data-lucide="calendar" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-secondary"></i>
                    <input type="date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" required
                        class="w-full pl-11 pr-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                </div>
                @error('sale_date') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Sale Price ($) *</label>
                <div class="relative">
                    <i data-lucide="dollar-sign" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-secondary"></i>
                    <input type="number" name="price" id="salePrice" value="{{ old('price') }}" required min="0" step="0.01" placeholder="0.00"
                        class="w-full pl-11 pr-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                </div>
                @error('price') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="relative md:col-span-2">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Status *</label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    @foreach (['Negotiation', 'Pending Finance', 'Completed', 'Offer Rejected'] as $status)
                        <label class="relative flex items-center gap-3 p-4 rounded-xl ring-1 ring-border bg-[#F1F3F6] cursor-pointer has-[:checked]:ring-2 has-[:checked]:ring-primary has-[:checked]:bg-accent-blue transition-all">
                            <input type="radio" name="status" value="{{ $status }}"
                                {{ old('status') === $status ? 'checked' : '' }}
                                class="appearance-none w-4 h-4 rounded-full ring-2 ring-border checked:ring-4 checked:ring-primary transition-all shrink-0">
                            <span class="text-sm font-medium text-foreground">{{ $status }}</span>
                        </label>
                    @endforeach
                </div>
                @error('status') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="relative md:col-span-2">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Notes</label>
                <textarea name="notes" rows="3" placeholder="Additional notes about the sale..." maxlength="2000"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all resize-none">{{ old('notes') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('sales.index') }}" class="px-6 py-3 bg-[#F1F3F6] text-foreground rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-hover transition-all duration-300 shadow-sm flex items-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i>
            Record Sale
        </button>
    </div>
</form>

@push('scripts')
<script>
    const carPrices = @json($cars->mapWithKeys(fn($c) => [$c->id => $c->price]));

    function selectCar(id) {
        document.querySelectorAll('[id^="car-card-"]').forEach(el => {
            el.classList.remove('ring-2', 'ring-primary', 'bg-accent-blue');
            el.classList.add('ring-1', 'ring-border');
        });
        document.querySelectorAll('[id^="check-"]').forEach(el => el.classList.add('hidden'));

        const card = document.getElementById('car-card-' + id);
        if (card) {
            card.classList.remove('ring-1', 'ring-border');
            card.classList.add('ring-2', 'ring-primary', 'bg-accent-blue');
            document.getElementById('check-' + id).classList.remove('hidden');
        }

        document.querySelector('input[name="car_id"]').value = id;

        if (carPrices[id]) {
            document.getElementById('salePrice').value = carPrices[id];
        }
    }

    function fillCustomerData() {
        const select = document.getElementById('customerSelect');
        const selected = select.options[select.selectedIndex];

        if (selected && selected.value) {
            document.getElementById('buyerName').value = selected.dataset.name || '';
            document.getElementById('buyerPhone').value = selected.dataset.phone || '';
            document.getElementById('buyerEmail').value = selected.dataset.email || '';
        }
    }

    window.addEventListener('load', () => {
        const preselected = document.querySelector('input[name="car_id"]');
        if (preselected && preselected.value) {
            selectCar(parseInt(preselected.value));
        }
        fillCustomerData();
    });
</script>
@endpush
@endsection
