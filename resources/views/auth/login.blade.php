@extends('layouts.auth')

@section('content')
<div class="flex w-full min-h-screen">
    {{-- Left: Form --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">
            {{-- Logo --}}
            <div class="flex items-center gap-3 mb-2">
                <div class="w-12 h-12 rounded-2xl bg-primary flex items-center justify-center text-white shadow-lg">
                    <i data-lucide="car" class="w-7 h-7"></i>
                </div>
                <span class="text-3xl font-extrabold text-foreground tracking-tight">AutoDeals</span>
            </div>
            <p class="text-secondary text-sm mb-10">Car Dealership Management</p>

            {{-- Errors --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 rounded-2xl ring-1 ring-red-200 flex items-start gap-3">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-error mt-0.5 shrink-0"></i>
                    <ul class="text-sm text-error-dark space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                {{-- Email --}}
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-secondary">
                        <i data-lucide="mail" class="w-5 h-5"></i>
                    </div>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder=" "
                        class="peer w-full pl-12 pr-4 pt-6 pb-2 bg-[#F1F3F6] rounded-2xl text-foreground text-sm outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all duration-300">
                    <label for="email"
                        class="absolute left-12 top-1/2 -translate-y-1/2 text-secondary text-sm transition-all duration-300 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:top-4 peer-focus:text-xs peer-[:not(:placeholder-shown)]:top-4 peer-[:not(:placeholder-shown)]:text-xs">
                        Email Address
                    </label>
                </div>

                {{-- Password --}}
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2 text-secondary">
                        <i data-lucide="lock" class="w-5 h-5"></i>
                    </div>
                    <input type="password" name="password" id="password" required placeholder=" "
                        class="peer w-full pl-12 pr-12 pt-6 pb-2 bg-[#F1F3F6] rounded-2xl text-foreground text-sm outline-none ring-1 ring-transparent focus-within:ring-2 focus-within:ring-primary transition-all duration-300">
                    <label for="password"
                        class="absolute left-12 top-1/2 -translate-y-1/2 text-secondary text-sm transition-all duration-300 peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-sm peer-focus:top-4 peer-focus:text-xs peer-[:not(:placeholder-shown)]:top-4 peer-[:not(:placeholder-shown)]:text-xs">
                        Password
                    </label>
                    <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-secondary hover:text-foreground transition-colors">
                        <i data-lucide="eye" id="pwdEye" class="w-5 h-5"></i>
                        <i data-lucide="eye-off" id="pwdEyeOff" class="w-5 h-5 hidden"></i>
                    </button>
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full py-3.5 bg-primary text-white rounded-2xl text-sm font-semibold hover:bg-primary-hover transition-all duration-300 shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    Sign In to Portal
                </button>
            </form>

            <p class="mt-8 text-center text-xs text-secondary">
                Need access? <a href="#" onclick="event.preventDefault(); showNotif('Contact your administrator.')" class="text-primary font-semibold hover:underline">Contact Administrator</a>
            </p>
        </div>
    </div>

    {{-- Right: Image Banner --}}
    <div class="hidden lg:block w-1/2 relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1562141961-b5d189fa4e27?q=80&w=2070&auto=format&fit=crop"
            alt="" class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-black/20 to-transparent"></div>

        {{-- Overlay Card --}}
        <div class="absolute bottom-10 right-10 bg-white/90 backdrop-blur-md rounded-3xl px-8 py-6 shadow-2xl max-w-[240px]">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white">
                    <i data-lucide="car" class="w-5 h-5"></i>
                </div>
                <span class="font-bold text-foreground text-sm">AutoDeals</span>
            </div>
            <p class="text-3xl font-extrabold text-foreground">200+</p>
            <p class="text-xs text-secondary">Cars in Stock</p>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const pwd = document.getElementById('password');
        const eye = document.getElementById('pwdEye');
        const eyeOff = document.getElementById('pwdEyeOff');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            eye.classList.add('hidden');
            eyeOff.classList.remove('hidden');
        } else {
            pwd.type = 'password';
            eye.classList.remove('hidden');
            eyeOff.classList.add('hidden');
        }
    }

    function showNotif(msg) {
        const div = document.createElement('div');
        div.className = 'fixed top-4 right-4 z-50 flex items-center gap-3 px-5 py-4 bg-white rounded-2xl shadow-lg border border-[#E8F0FE]';
        div.style.animation = 'slideUpFade 0.4s ease forwards';
        div.innerHTML = `<div class="w-8 h-8 rounded-full bg-[#E8F0FE] flex items-center justify-center"><i data-lucide="info" class="w-5 h-5 text-primary"></i></div><p class="text-sm font-medium text-foreground">${msg}</p>`;
        document.body.appendChild(div);
        lucide.createIcons();
        setTimeout(() => div.remove(), 3000);
    }
</script>
@endsection
