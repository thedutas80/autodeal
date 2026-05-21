@extends('layouts.app', ['title' => 'Customers'])

@section('page_title', 'Customers')

@section('content')
<div class="bg-white rounded-3xl ring-1 ring-border shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-border">
        <p class="text-sm text-secondary">{{ $customers->count() }} total customers</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs font-semibold text-secondary uppercase tracking-wider bg-[#F8F9FB]">
                    <th class="px-6 py-4">Customer</th>
                    <th class="px-6 py-4">Contact</th>
                    <th class="px-6 py-4">Sales</th>
                    <th class="px-6 py-4">Joined</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($customers as $customer)
                    <tr class="hover:bg-[#F8F9FB] transition-colors">
                        <td class="px-6 py-4">
                            <a href="{{ route('customers.show', $customer) }}" class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-sm font-bold text-primary shrink-0">
                                    {{ substr($customer->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-foreground">{{ $customer->name }}</p>
                                </div>
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            @if ($customer->email)
                                <p class="text-foreground">{{ $customer->email }}</p>
                            @endif
                            @if ($customer->phone)
                                <p class="text-xs text-secondary">{{ $customer->phone }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-accent-blue text-primary">
                                {{ $customer->sales_count }} sales
                            </span>
                        </td>
                        <td class="px-6 py-4 text-secondary">{{ $customer->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('customers.show', $customer) }}" class="p-2 rounded-lg text-secondary hover:text-primary hover:bg-accent-blue transition-all" title="View">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                                <a href="{{ route('customers.edit', $customer) }}" class="p-2 rounded-lg text-secondary hover:text-primary hover:bg-accent-blue transition-all" title="Edit">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-secondary">
                            <i data-lucide="users" class="w-12 h-12 mx-auto mb-3 opacity-30"></i>
                            <p class="text-base font-semibold text-foreground mb-1">No customers yet</p>
                            <p class="text-sm">Start by adding your first customer.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
