@extends('layouts.app', ['title' => 'Edit ' . $customer->name])

@section('page_title', 'Edit Customer')

@section('content')
<form method="POST" action="{{ route('customers.update', $customer) }}" class="max-w-2xl mx-auto space-y-6">
    @csrf
    @method('PUT')

    <div class="bg-white rounded-3xl ring-1 ring-border p-6 shadow-sm">
        <h2 class="text-base font-bold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="user" class="w-5 h-5 text-primary"></i>
            Customer Information
        </h2>
        <div class="space-y-5">
            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Name *</label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required placeholder="Full name"
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                @error('name') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="relative">
                    <label class="block text-xs font-semibold text-secondary mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', $customer->email) }}" placeholder="customer@example.com"
                        class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                    @error('email') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="relative">
                    <label class="block text-xs font-semibold text-secondary mb-1.5">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" placeholder="+1 234 567 890"
                        class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all">
                    @error('phone') <p class="text-xs text-error mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="relative">
                <label class="block text-xs font-semibold text-secondary mb-1.5">Address</label>
                <textarea name="address" rows="3" placeholder="Customer address..."
                    class="w-full px-4 py-3 bg-[#F1F3F6] rounded-xl text-sm text-foreground outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all resize-none">{{ old('address', $customer->address) }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('customers.index') }}" class="px-6 py-3 bg-[#F1F3F6] text-foreground rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">Cancel</a>
        <button type="submit" class="px-6 py-3 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-hover transition-all duration-300 shadow-sm flex items-center gap-2">
            <i data-lucide="save" class="w-4 h-4"></i>
            Update Customer
        </button>
    </div>
</form>
@endsection
