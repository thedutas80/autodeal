<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoDeals - @yield('title', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-sans: 'Lexend Deca', sans-serif;
            --color-primary: #165DFF;
            --color-primary-hover: #0E4BD9;
            --color-foreground: #080C1A;
            --color-secondary: #6A7686;
            --color-muted: #EFF2F7;
            --color-border: #F3F4F3;
            --color-card-grey: #F1F3F6;
            --color-success: #30B22D;
            --color-error: #ED6B60;
            --color-warning: #FED71F;
            --color-info: #C9E6FC;
            --color-accent-blue: #E8F0FE;
            --color-accent-teal: #E0F7FA;
            --color-accent-sky: #F0F8FF;
            --color-success-light: #E8F5E9;
            --color-success-dark: #2E7D32;
            --color-error-dark: #C62828;
            --color-warning-light: #FFF8E1;
            --color-warning-dark: #F57F17;
        }
        * { font-family: 'Lexend Deca', sans-serif; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        select { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236A7686' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 16px; padding-right: 36px; }
        .toast-enter { animation: slideInRight 0.4s ease forwards; }
        @keyframes slideInRight {
            0% { opacity: 0; transform: translateX(100%); }
            100% { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideUpFade {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#EFF2F7] min-h-screen font-[Lexend_Deca]">

    <div class="min-h-screen lg:flex">

        {{-- Overlay --}}
        <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/40 z-20 lg:hidden hidden"></div>

        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed lg:static z-30 h-full lg:h-auto w-[280px] bg-white border-r border-[#F3F4F3] flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 shrink-0">
            {{-- Logo --}}
            <div class="flex items-center gap-3 px-6 pt-6 pb-4">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white shrink-0">
                    <i data-lucide="car" class="w-6 h-6"></i>
                </div>
                <span class="text-xl font-bold text-foreground tracking-tight">AutoDeals</span>
            </div>

            {{-- Nav --}}
            <nav class="flex-1 px-4 py-6 space-y-1.5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-primary text-white shadow-sm' : 'text-secondary hover:bg-[#F1F3F6] hover:text-foreground' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('cars.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('cars.*') ? 'bg-primary text-white shadow-sm' : 'text-secondary hover:bg-[#F1F3F6] hover:text-foreground' }}">
                    <i data-lucide="warehouse" class="w-5 h-5"></i>
                    <span>Inventory</span>
                </a>
                <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('customers.*') ? 'bg-primary text-white shadow-sm' : 'text-secondary hover:bg-[#F1F3F6] hover:text-foreground' }}">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span>Customers</span>
                </a>
                <a href="{{ route('sales.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-300 {{ request()->routeIs('sales.*') ? 'bg-primary text-white shadow-sm' : 'text-secondary hover:bg-[#F1F3F6] hover:text-foreground' }}">
                    <i data-lucide="receipt" class="w-5 h-5"></i>
                    <span>Sales</span>
                </a>
            </nav>

            {{-- Profile --}}
            <div class="px-4 pb-6">
                <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#F1F3F6]">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=40&h=40&fit=crop&crop=face" alt="" class="w-10 h-10 rounded-full object-cover">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-foreground truncate">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-secondary truncate">Sales Manager</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="text-secondary hover:text-error transition-colors" title="Logout">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 min-w-0 flex flex-col min-h-screen">
            {{-- Navbar --}}
            <header class="sticky top-0 z-10 bg-white/80 backdrop-blur-md border-b border-[#F3F4F3] px-4 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg hover:bg-[#F1F3F6] transition-colors">
                        <i data-lucide="menu" class="w-6 h-6 text-foreground"></i>
                    </button>
                    <h1 class="text-lg font-bold text-foreground">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3">
                    @php
                        $navBtn = match(true) {
                            request()->routeIs('cars.*') => ['route' => 'cars.create', 'label' => 'Add Vehicle', 'icon' => 'plus'],
                            request()->routeIs('customers.*') => ['route' => 'customers.create', 'label' => 'Add Customer', 'icon' => 'user-plus'],
                            request()->routeIs('sales.*') => ['route' => 'sales.create', 'label' => 'New Sale', 'icon' => 'receipt'],
                            default => null,
                        };
                    @endphp
                    @if ($navBtn)
                        <a href="{{ route($navBtn['route']) }}" class="hidden sm:flex items-center gap-2 px-5 py-2.5 bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-hover transition-all duration-300 shadow-sm">
                            <i data-lucide="{{ $navBtn['icon'] }}" class="w-4 h-4"></i>
                            {{ $navBtn['label'] }}
                        </a>
                    @endif
                </div>
            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-4 lg:p-8">
                @if (session('success'))
                    <div id="toast" class="fixed top-4 right-4 z-50 flex items-center gap-3 px-5 py-4 bg-white rounded-2xl shadow-lg border border-[#E8F5E9] toast-enter">
                        <div class="w-8 h-8 rounded-full bg-success-light flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-5 h-5 text-success-dark"></i>
                        </div>
                        <p class="text-sm font-medium text-foreground">{{ session('success') }}</p>
                        <button onclick="document.getElementById('toast').remove()" class="ml-2 text-secondary hover:text-foreground">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif
                @if (session('error'))
                    <div id="toast" class="fixed top-4 right-4 z-50 flex items-center gap-3 px-5 py-4 bg-white rounded-2xl shadow-lg border border-[#FFEBEE] toast-enter">
                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-error"></i>
                        </div>
                        <p class="text-sm font-medium text-foreground">{{ session('error') }}</p>
                        <button onclick="document.getElementById('toast').remove()" class="ml-2 text-secondary hover:text-foreground">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar').classList.toggle('translate-x-0');
            document.getElementById('sidebarOverlay').classList.toggle('hidden');
        }

        lucide.createIcons();

        function showNotif(msg) {
            const div = document.createElement('div');
            div.className = 'fixed top-4 right-4 z-50 flex items-center gap-3 px-5 py-4 bg-white rounded-2xl shadow-lg border border-[#E8F0FE] toast-enter';
            div.innerHTML = `<div class="w-8 h-8 rounded-full bg-[#E8F0FE] flex items-center justify-center"><i data-lucide="info" class="w-5 h-5 text-primary"></i></div><p class="text-sm font-medium text-foreground">${msg}</p>`;
            document.body.appendChild(div);
            lucide.createIcons();
            setTimeout(() => div.remove(), 3000);
        }

        setTimeout(() => {
            const t = document.getElementById('toast');
            if (t) t.remove();
        }, 4000);
    </script>
    @stack('scripts')
</body>
</html>
