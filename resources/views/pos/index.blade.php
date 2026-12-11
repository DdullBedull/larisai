<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Grill Restaurant - POS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Inter',system-ui,sans-serif] antialiased">
    <div class="w-full max-w-[1280px] bg-white rounded-2xl shadow-lg overflow-hidden grid grid-cols-[56px_1fr_300px]" style="height: calc(100vh - 48px); max-height: 900px;">
        
        <!-- Sidebar -->
        <div class="flex flex-col items-center py-6 gap-5" style="background: #F5F6F7;">
            <svg class="w-7 h-7" viewBox="0 0 28 28" fill="none"><path d="M14 2L4 7v8c0 6.5 4.5 10.5 10 11 5.5-.5 10-4.5 10-11V7l-10-5z" fill="#1B9174"/></svg>
            <button class="w-9 h-9 flex items-center justify-center rounded-lg transition-all duration-150" style="color: #111827; opacity: 0.75;" @mouseenter="$el.style.background='#E6F4F0'" @mouseleave="$el.style.background='transparent'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><path d="M9 22V12h6v10"/></svg>
            </button>
            <button class="w-9 h-9 flex items-center justify-center rounded-lg transition-all duration-150" style="background: #E6F4F0; color: #1B9174;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </button>
            <button class="w-9 h-9 flex items-center justify-center rounded-lg transition-all duration-150" style="color: #111827; opacity: 0.75;" @mouseenter="$el.style.background='#E6F4F0'" @mouseleave="$el.style.background='transparent'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            </button>
            <button class="w-9 h-9 flex items-center justify-center rounded-lg transition-all duration-150" style="color: #111827; opacity: 0.75;" @mouseenter="$el.style.background='#E6F4F0'" @mouseleave="$el.style.background='transparent'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 2h6l2 7H7l2-7z"/><path d="M5.5 9a7.5 7.5 0 0015 0"/></svg>
            </button>
            <button class="w-9 h-9 flex items-center justify-center rounded-lg transition-all duration-150" style="color: #111827; opacity: 0.75;" @mouseenter="$el.style.background='#E6F4F0'" @mouseleave="$el.style.background='transparent'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M19 21l-7-5-7 5V5a2 2 0 012-2h10a2 2 0 012 2z"/></svg>
            </button>
        </div>
        
        <!-- Main Content -->
        <div class="overflow-y-auto p-6" style="background: #F5F6F7;">
            <!-- Header -->
            <div class="flex items-start justify-between mb-6">
                <div>
                    <div class="text-[10px] leading-tight" style="color: #6B7280;">{{ date('F d, Y') }}</div>
                    <h1 class="text-[22px] font-semibold leading-tight" style="color: #111827;">Grill Restaurant</h1>
                </div>
                <div class="flex items-center gap-3 bg-white border rounded-[10px] px-3 h-9 w-[300px]" style="border-color: #E3E6E8;">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" style="color: #6B7280;"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    <input type="text" placeholder="Search Here" x-model="search" class="flex-1 text-xs outline-none border-0 p-0 focus:ring-0" style="color: #111827;">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" style="color: #6B7280;"><path d="M3 6h18M7 12h10M10 18h4"/></svg>
                </div>
            </div>
            
            <!-- Section Title -->
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-semibold" style="color: #111827;">Find The Best Food</h2>
                <a href="#" class="text-xs font-semibold" style="color: #1B9174;">View All</a>
            </div>
            
            <!-- Category Chips -->
            <div class="flex gap-2 mb-5 overflow-x-auto pb-2 scrollbar-hide">
                <template x-for="cat in categories" :key="cat">
                    <button @click="category = cat" 
                             class="px-3 h-7 rounded-md text-[11px] font-medium whitespace-nowrap transition-all duration-150 flex-shrink-0"
                             :style="category === cat ? 'background: #1B9174; color: white;' : 'background: #EDEFF1; color: #111827;'">
                        <span x-text="cat"></span>
                    </button>
                </template>
            </div>
            
            <!-- Product Grid -->
            <div class="grid grid-cols-3 gap-4">
                <template x-for="product in filtered" :key="product.id">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-lg transition-all duration-150 flex flex-col">
                        <div class="flex items-center justify-center h-20 w-20 rounded-full bg-emerald-100 text-4xl">
                            <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2zm0 6c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-1">
                                <div class="text-[13px] font-semibold leading-tight text-gray-900" x-text="product.name"></div>
                                <div class="text-sm text-gray-500" x-text="'Rp ' + product.price.toLocaleString('id-ID')"></div>
                            </div>
                            <p class="text-[10px] leading-[1.4] text-gray-600" x-text="product.desc"></p>
                            <div class="flex items-center justify-between mt-2">
                                <div class="flex items-center gap-1">
                                    <svg class="w-3 h-3 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 20 20">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                    </svg>
                                    <span class="text-[11px] font-semibold text-gray-600" x-text="product.rating.toFixed(1)"></span>
                                </div>
                                <button @click="addToCart(product)" class="px-2 h-5 rounded text-[10px] font-semibold text-white transition-all duration-150"
                                        style="background: #1B9174;"
                                        @mouseenter="$el.style.background='#157A62'"
                                        @mouseleave="$el.style.background='#1B9174'"
                                        :aria-label="'Add ' + product.name + ' to cart'">
                                    Add to cart
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Order Panel -->
        <div class="flex flex-col bg-white border-l" style="border-color: #E3E6E8;">
            <div class="p-4 border-b" style="border-color: #E3E6E8;">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-semibold" style="color: #111827;">My Order</h3>
                    <button class="w-5 h-5 rounded border flex items-center justify-center" style="border-color: #E3E6E8;" aria-label="Close order panel">
                        <svg class="w-3 h-3" stroke="currentColor" stroke-width="2" fill="none"><path d="M18 6L6 18M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="flex gap-1.5">
                    <template x-for="type in orderTypes" :key="type">
                        <button @click="orderType = type" 
                                class="flex-1 h-[22px] rounded-full text-[10px] font-medium transition-all duration-150"
                                :style="orderType === type ? 'background: #1B9174; color: white;' : 'border: 1px solid #E3E6E8; color: #111828; background: transparent;'">
                            <span x-text="type"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4">
                <div class="space-y-2">
                    <template x-for="item in cart" :key="item.id">
                        <div class="bg-white rounded-xl p-2 shadow-sm shadow-[#E3E6E8] w-full" style="border-color: #E3E6E8;">
                            <div class="flex gap-2">
                                <div class="w-9 h-9 rounded-full flex items-center justify-center text-lg flex-shrink-0" style="background: #EDEFF1;">🍽️</div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between mb-0.5">
                                        <div class="text-xs font-semibold leading-tight" style="color: #111827;" x-text="item.name"></div>
                                        <button @click="removeItem(item.id)" class="ml-1 flex-shrink-0" :aria-label="'Remove ' + item.name">
                                            <svg class="w-3 h-3" fill="none" stroke="#E5484D" stroke-width="2"><path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m3 0v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6h14z"/></svg>
                                        </button>
                                    </div>
                                    <div class="text-[10px] mb-1" style="color: #6B7280;">Small Size</div>
                                    <div class="flex items-center justify-between">
                                        <div class="text-[13px] font-semibold" style="color: #1B9174;" x-text="'Rp ' + (item.price * item.qty).toLocaleString('id-ID')"></div>
                                        <div class="flex items-center gap-1.5">
                                            <button @click="item.qty > 1 && item.qty--" class="w-4 h-4 rounded-full border flex items-center justify-center" style="border-color: #E3E6E8;" :aria-label="'Decrease quantity of ' + item.name">
                                                <svg class="w-2 h-2" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/></svg>
                                            </button>
                                            <span class="text-[11px] font-semibold w-5 text-center" style="color: #111827;" x-text="item.qty.toString().padStart(2, '0')"></span>
                                            <button @click="item.qty++" class="w-4 h-4 rounded-full border flex items-center justify-center" style="border-color: #E3E6E8;" :aria-label="'Increase quantity of ' + item.name">
                                                <svg class="w-2 h-2" stroke="currentColor" stroke-width="2"><path d="M12 5v14m-7-7h14"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                    <p x-show="cart.length === 0" class="text-xs text-center py-8" style="color: #6B7280;">Cart is empty</p>
                </div>
            </div>

            <div class="p-4 border-t" style="border-color: #E3E6E8;">
                <div class="space-y-2 mb-3 text-[11px]">
                    <div class="flex justify-between">
                        <span style="color: #111827;">Items</span>
                        <span style="color: #1B9174;" x-text="'Rp ' + itemsTotal.toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between">
                        <span style="color: #111827;">Discount</span>
                        <span style="color: #E5484D;">-Rp 3.000</span>
                    </div>
                    <div class="border-t pt-2" style="border-color: #E3E6E8;">
                        <div class="flex justify-between font-semibold">
                            <span style="color: #111827;">Total Amount</span>
                            <span style="color: #1B9174;" x-text="'Rp ' + (itemsTotal - 3000).toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <h4 class="text-sm font-semibold mb-2" style="color: #111827;">Payments</h4>
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="method in paymentMethods" :key="method">
                            <button @click="payment = method" 
                                    class="h-8 rounded-lg text-[11px] font-medium transition-all duration-150"
                                    :style="payment === method ? 'background: #1F2A37; color: white;' : 'border: 1px solid #E3E6E8; color: #6B7288; background: white;'">
                                <span x-text="method"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <button @click="checkout()" 
                        :disabled="cart.length === 0 || loading"
                        class="w-full h-10 rounded-lg text-[13px] font-semibold text-white transition-all duration-150"
                        :style="cart.length === 0 ? 'background: #1B9174; opacity: 0.5; cursor: not-allowed;' : 'background: #1B9174;'"
                        @mouseenter="cart.length > 0 && ($el.style.background='#157A62')"
                        @mouseleave="cart.length > 0 && ($el.style.background='#1B9174')">
                    <span x-show="!loading">Checkout</span>
                    <span x-show="loading">Processing...</span>
                </button>
                <p x-show="error" x-text="error" class="mt-2 text-xs" style="color: #E5484D;"></p>
                <p x-show="ok" x-text="ok" class="mt-2 text-xs" style="color: #1B9174;"></p>
            </div>
        </div>
    </div>

    <script>
        function pos(menus) {
            const mockData = [
                { id: 1, name: "Onion Pizza", price: 60000, category: "Pizza", rating: 5.0, desc: "With Onion, cheese, Olives And many more...", fav: false },
                { id: 2, name: "Mix Veg", price: 85100, category: "Fast Food", rating: 5.0, desc: "With Onion, cheese, Olives And many more...", fav: false },
                { id: 3, name: "noodle soup.", price: 50000, category: "Noodle", rating: 5.0, desc: "With Onion, cheese, Olives And many more...", fav: false },
                { id: 4, name: "Salad", price: 15000, category: "Fast Food", rating: 5.0, desc: "With Onion, cheese, Olives And many more...", fav: false },
                { id: 5, name: "Makai Shorba", price: 65500, category: "Noodle", rating: 5.0, desc: "With Onion, cheese, Olives And many more...", fav: false },
                { id: 6, name: "Egg Corn", price: 45000, category: "Fast Food", rating: 5.0, desc: "With Onion, cheese, Olives And many more...", fav: false }
            ];
            const products = menus.length > 0 ? menus.map(m => ({ ...m, category: 'All', rating: 5.0, desc: 'Delicious food', fav: false })) : mockData;
            
            return {
                products,
                category: 'All',
                categories: ['All', 'Pizza', 'Fast Food', 'Noodle', 'Desert', 'Sea Food', 'Sushi', 'Ramen'],
                search: '',
                cart: [],
                orderType: 'Dine',
                orderTypes: ['Dine', 'Pick Up', 'Delivery'],
                payment: 'Cash',
                paymentMethods: ['Cash', 'Debit', 'E-Wallet'],
                error: '',
                ok: '',
                loading: false,
                
                get filtered() {
                    let items = this.category === 'All' ? this.products : this.products.filter(p => p.category === this.category);
                    if (this.search.trim()) {
                        const q = this.search.toLowerCase();
                        items = items.filter(p => p.name.toLowerCase().includes(q));
                    }
                    return items;
                },
                
                get itemsTotal() {
                    return this.cart.reduce((sum, item) => sum + item.price * item.qty, 0);
                },
                
                toggleFav(id) {
                    const p = this.products.find(x => x.id === id);
                    if (p) p.fav = !p.fav;
                },
                
                addToCart(product) {
                    const existing = this.cart.find(x => x.id === product.id);
                    if (existing) {
                        existing.qty++;
                    } else {
                        this.cart.push({ id: product.id, name: product.name, price: product.price, qty: 1 });
                    }
                    this.error = '';
                    this.ok = '';
                },
                
                removeItem(id) {
                    this.cart = this.cart.filter(x => x.id !== id);
                },
                
                async checkout() {
                    this.loading = true;
                    this.error = '';
                    this.ok = '';
                    
                    try {
                        const res = await fetch('{{ route('pos.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            },
                            body: JSON.stringify({ items: this.cart.map(item => ({ menu_id: item.id, qty: item.qty })) }),
                        });
                        const data = await res.json();
                        
                        if (!res.ok) {
                            this.error = data.message || 'Transaction failed';
                            return;
                        }
                        
                        this.ok = data.message + ' Total Rp ' + (data.total / 100).toLocaleString('id-ID');
                        this.cart = [];
                    } catch (err) {
                        this.error = 'Network error';
                    } finally {
                        this.loading = false;
                    }
                }
            };
        }
    </script>
</body>
</html>