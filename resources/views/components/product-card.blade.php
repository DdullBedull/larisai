<div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-150 flex flex-col">
    <div class="flex items-center justify-center h-20 w-20 rounded-full bg-emerald-100 text-4xl">
        <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2zm0 6c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2z"/>
        </svg>
    </div>
    <div class="flex-1">
        <div class="flex items-center justify-between mb-1">
            <div class="text-[13px] font-semibold leading-tight text-gray-900" x-text="name"></div>
            <div class="text-sm text-gray-500" x-text="price"></div>
        </div>
        <p class="text-[10px] leading-[1.4] text-gray-600" x-text="desc"></p>
        <div class="flex items-center justify-between mt-2">
            <div class="flex items-center gap-1">
                <svg class="w-3 h-3 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 20 20">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                </svg>
                <span class="text-[11px] font-semibold text-gray-600" x-text="rating.toFixed(1)"></span>
            </div>
            <button @click="addToCart(product)" class="px-2 h-5 rounded text-[10px] font-semibold text-white transition-all duration-150"
                style="background: var(--color-primary);"
                @mouseenter="$el.style.background='var(--color-primary-hover)'"
                @mouseleave="$el.style.background='var(--color-primary)'"
                :aria-label="'Add ' + product.name + ' to cart'">
                Add to cart
            </button>
        </div>
    </div>
</div>