<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Nama Kedai -->
        <div>
            <label for="name" class="text-sm font-bold text-emerald-950 mb-2 block">Nama Kedai</label>
            <x-text-input id="name" class="block w-full py-3.5 pl-4 pr-4 border-2 border-emerald-200 rounded-2xl focus:border-amber-400 focus:ring-2 focus:ring-amber-200 transition-colors" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Nama kedai kamu" />
            @error('name')
                <div class="mt-2 text-sm text-emerald-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="text-sm font-bold text-emerald-950 mb-2 block">Email</label>
            <x-text-input id="email" class="block w-full py-3.5 pl-4 pr-4 border-2 border-emerald-200 rounded-2xl focus:border-amber-400 focus:ring-2 focus:ring-amber-200 transition-colors" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="alamamail@example.com" />
            @error('email')
                <div class="mt-2 text-sm text-emerald-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="text-sm font-bold text-emerald-950 mb-2 block">Password</label>
            <x-text-input id="password" class="block w-full py-3.5 pl-4 pr-4 border-2 border-emerald-200 rounded-2xl focus:border-amber-400 focus:ring-2 focus:ring-amber-200 transition-colors" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            @error('password')
                <div class="mt-2 text-sm text-emerald-600">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="text-sm font-bold text-emerald-950 mb-2 block">Konfirmasi Password</label>
            <x-text-input id="password_confirmation" class="block w-full py-3.5 pl-4 pr-4 border-2 border-emerald-200 rounded-2xl focus:border-amber-400 focus:ring-2 focus:ring-amber-200 transition-colors" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password" />
            @error('password_confirmation')
                <div class="mt-2 text-sm text-emerald-600">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="w-full py-3.5 rounded-2xl bg-amber-400 text-emerald-950 font-bold text-lg hover:bg-amber-500 transition-all shadow-lg shadow-amber-200">
            Daftar
        </button>

        <div class="text-center text-sm text-emerald-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-emerald-950 hover:text-amber-600 transition-colors">Masuk</a>
        </div>
    </form>
</x-guest-layout>
