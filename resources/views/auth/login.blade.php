<x-guest-layout>
    <!-- Session Status -->
    @if(session('status'))
        <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="text-sm font-bold text-emerald-950 mb-2 block">Email</label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5V21l-9-5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v7"></path>
                </svg>
                <x-text-input id="email" class="block w-full pl-12 pr-4 py-3 border-2 border-emerald-200 rounded-2xl focus:border-amber-400 focus:ring-2 focus:ring-amber-200 transition-colors" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="alamamail@example.com" />
            </div>
            @error('email')
                <div class="mt-2 text-sm text-emerald-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="text-sm font-bold text-emerald-950 mb-2 block">Password</label>
            <div class="relative">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="2" y="5" width="20" height="14" rx="2" ry="2" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="4" y1="11" x2="20" y2="11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <x-text-input id="password" class="block w-full pl-12 pr-4 py-3 border-2 border-emerald-200 rounded-2xl focus:border-amber-400 focus:ring-2 focus:ring-amber-200 transition-colors" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password" />
            </div>
            @error('password')
                <div class="mt-2 text-sm text-emerald-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center gap-3">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-emerald-300 text-amber-500 focus:ring-amber-400">
                <span class="text-sm text-emerald-700">Ingat saya</span>
            </label>
            @if (Route::has('password.request'))
                <a class="ml-auto text-sm text-emerald-600 hover:text-emerald-950 transition-colors" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full py-3.5 rounded-2xl bg-amber-400 text-emerald-950 font-bold text-lg hover:bg-amber-500 transition-all shadow-lg shadow-amber-200">
            Masuk
        </button>

        <div class="text-center text-sm text-emerald-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-emerald-950 hover:text-amber-600 transition-colors">Daftar sekarang</a>
        </div>
    </form>
</x-guest-layout>
