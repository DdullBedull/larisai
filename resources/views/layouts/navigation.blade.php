@php
    $links = collect([
        ['dashboard',        'Dashboard', 'dashboard',   ['pemilik']],
        ['ingredients.index','Bahan',     'ingredients.*',['pemilik', 'gudang']],
        ['menus.index',      'Menu',      'menus.*',     ['pemilik']],
        ['pos.index',        'Kasir',     'pos.*',       ['pemilik', 'kasir']],
        ['analytics.index',  'Analitik',  'analytics.*', ['pemilik']],
        ['content.index',    'Konten',    'content.*',   ['pemilik']],
        ['restock.index',    'Stok',      'restock.*',   ['pemilik', 'gudang']],
        ['pricing.index',    'Harga',     'pricing.*',   ['pemilik']],
        ['staff.index',      'Staf',      'staff.*',     ['pemilik']],
    ])->filter(fn ($l) => in_array(Auth::user()->role, $l[3]))->values();
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-emerald-50 shadow-sm sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route(Auth::user()->homeRoute()) }}" class="flex items-center gap-2 group">
                        <x-application-logo class="h-8 w-auto group-hover:scale-105 transition-transform" />
                        <span class="text-xl font-black text-emerald-950">Laris<span class="text-amber-500">AI</span></span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:space-x-2 sm:-my-px sm:ms-8 sm:flex">
                    @foreach($links as [$route, $label, $activePattern])
                        <a href="{{ route($route) }}" 
                           class="inline-flex items-center px-3 py-2 text-sm font-medium transition-all duration-200 rounded-xl hover:bg-emerald-50 hover:text-emerald-900 {{ request()->routeIs($activePattern) ? 'text-emerald-900 bg-emerald-50' : 'text-emerald-600' }}">
                            {{ __($label) }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2.5 text-sm font-medium rounded-xl bg-emerald-50 text-emerald-900 hover:bg-emerald-100 focus:outline-none transition-all duration-200 group">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 group-hover:bg-amber-400 transition-colors"></span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">{{ ucfirst(Auth::user()->role) }}</span>
                            </div>
                            <svg class="ms-1.5 h-4 w-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-emerald-600 hover:text-emerald-900 hover:bg-emerald-50 transition-all">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="sm:hidden bg-white border-t border-emerald-50 shadow-lg">
        <div class="pt-2 pb-3 space-y-1 px-4">
            @foreach($links as [$route, $label])
                <a href="{{ route($route) }}" 
                   class="block px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 hover:bg-emerald-50 hover:text-emerald-900 {{ request()->routeIs($route . '*') ? 'text-emerald-900 bg-emerald-50' : 'text-emerald-600' }}">
                    {{ __($label) }}
                </a>
            @endforeach
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-emerald-100">
            <div class="px-6 py-3">
                <div class="font-bold text-base text-emerald-900">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-emerald-600">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1 px-4">
                <a href="{{ route('profile.edit') }}" class="block px-4 py-3 rounded-xl text-sm font-medium text-emerald-600 hover:bg-emerald-50 hover:text-emerald-900 transition-all">
                    Profile
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-3 rounded-xl text-sm font-medium text-emerald-600 hover:bg-emerald-50 hover:text-emerald-900 transition-all">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
