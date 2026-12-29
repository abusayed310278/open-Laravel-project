@extends('layouts.app')

@section('title', $product->title)

@section('content')
    @if ($isPreview ?? false)
        <div class="bg-amber-500 text-white text-xs font-semibold px-4 py-2.5 text-center sticky top-0 z-50 shadow-sm flex items-center justify-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            <span>Preview Mode — You are previewing this product ({{ auth()->user()?->isAdmin() ? 'Admin' : 'Seller' }} Preview). It is currently <span class="uppercase tracking-wider font-bold underline">{{ $product->status->label() }}</span> and not visible to buyers.</span>
        </div>
    @endif

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <x-breadcrumb :items="[$product->category->name => route('categories.show', $product->category), $product->title => null]" class="mb-6" />

        @if ($isSellerBlocked ?? false)
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    <div>
                        <p class="text-sm font-bold text-red-900">You have blocked this seller ({{ $sellerName }}).</p>
                        <p class="text-xs text-red-700">Their products are hidden from your search results, feed, and recommendations.</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('users.unblock', $product->user) }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-3.5 py-1.5 text-xs font-bold text-red-700 bg-red-100 hover:bg-red-200 rounded-lg transition-colors cursor-pointer">
                        Unblock Seller
                    </button>
                </form>
            </div>
        @endif

        @php
            $galleryImages = ($product->images && $product->images->isNotEmpty())
                ? $product->images->map(fn($img) => $img->url())->values()
                : collect([$product->primaryImageUrl()]);
        @endphp

        <div class="relative">
            <div class="grid lg:grid-cols-5 gap-8 items-start">
                {{-- Gallery Card --}}
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl border border-gray-200/80 p-3.5 sm:p-4 shadow-2xs">
                        {{-- Gallery Header --}}
                        <div class="flex items-start justify-between gap-3 mb-3.5 px-0.5">
                            <div class="min-w-0">
                                <h2 class="text-sm font-semibold text-gray-900">Gallery Images</h2>
                                <p class="text-xs text-gray-400 mt-0.5 truncate">Explore all available photos of this product.</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @if ($galleryImages->count() > 1)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-200 whitespace-nowrap">
                                        <span id="gallery-counter-current">1</span>&nbsp;/&nbsp;{{ $galleryImages->count() }} photos
                                    </span>
                                @endif

                                {{-- Compare Button --}}
                                <button
                                    type="button"
                                    class="js-compare-btn w-8 h-8 rounded-full bg-gray-50 hover:bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500 hover:text-gray-900 hover:scale-105 active:scale-95 transition-all cursor-pointer"
                                    title="Compare product"
                                    aria-label="Compare product"
                                    data-compare-id="{{ $product->id }}"
                                    data-compare-title="{{ $product->title }}"
                                    data-compare-price="${{ number_format($product->price, 2) }}"
                                    data-compare-raw-price="{{ $product->price }}"
                                    data-compare-image="{{ $product->primaryImageUrl() }}"
                                    data-compare-brand="{{ $product->brand?->name }}"
                                    data-compare-category="{{ $product->category?->name }}"
                                    data-compare-condition="{{ $product->condition->label() }}"
                                    data-compare-rating="{{ number_format($averageRating, 1) }}"
                                    data-compare-seller="{{ $sellerName }}"
                                    data-compare-href="{{ route('products.show', $product) }}"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 4v12m0 0l4-4m-4 4l-4-4" />
                                    </svg>
                                </button>

                                {{-- Wishlist Button --}}
                                @auth
                                    <button
                                        type="submit"
                                        form="gallery-wishlist-form"
                                        class="w-8 h-8 rounded-full bg-gray-50 hover:bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500 hover:text-red-500 hover:scale-105 active:scale-95 transition-all cursor-pointer"
                                        title="Add to Wishlist"
                                        aria-label="Add to wishlist"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                @else
                                    <a
                                        href="{{ route('login') }}"
                                        class="w-8 h-8 rounded-full bg-gray-50 hover:bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-500 hover:text-red-500 hover:scale-105 active:scale-95 transition-all cursor-pointer"
                                        title="Log in to add to wishlist"
                                        aria-label="Log in to add to wishlist"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </a>
                                @endauth
                            </div>
                        </div>

                        {{-- Main Product Image Box --}}
                        <div id="main-img-wrapper" class="relative group bg-white dark:bg-slate-900 border border-gray-100 dark:border-slate-800 rounded-xl aspect-[4/3] sm:aspect-square flex items-center justify-center overflow-hidden cursor-pointer select-none" title="Click for full screen">
                            {{-- Fullscreen Button --}}
                            <button
                                type="button"
                                id="gallery-fullscreen-btn"
                                class="absolute top-3.5 right-3.5 z-20 w-9 h-9 rounded-full bg-black/50 hover:bg-black/70 text-white flex items-center justify-center shadow-md backdrop-blur-sm transition-all hover:scale-105 active:scale-95 cursor-pointer"
                                title="View fullscreen"
                                aria-label="View fullscreen"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                                </svg>
                            </button>

                            {{-- Prev/Next Circular Navigation --}}
                            @if ($galleryImages->count() > 1)
                                <button type="button" class="js-gallery-prev absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/95 hover:bg-white border border-gray-200/80 text-gray-700 flex items-center justify-center shadow-md transition-all hover:scale-110 active:scale-95 cursor-pointer select-none" aria-label="Previous image">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button type="button" class="js-gallery-next absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/95 hover:bg-white border border-gray-200/80 text-gray-700 flex items-center justify-center shadow-md transition-all hover:scale-110 active:scale-95 cursor-pointer select-none" aria-label="Next image">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            @endif

                            {{-- Main Product Image (Hover Zoom & Click to Open Lightbox) --}}
                            <img id="main-img" src="{{ $galleryImages->first() }}" alt="{{ $product->title }}" class="w-full h-full object-contain p-2 will-change-transform pointer-events-none origin-center transition-all duration-300 ease-out" loading="eager" fetchpriority="high" decoding="async">
                        </div>

                        {{-- Horizontal Thumbnails below Main Image --}}
                        @if ($galleryImages->count() > 1)
                            <div id="thumb-rail" class="flex items-center gap-2.5 mt-3.5 overflow-x-auto no-scrollbar py-1">
                                @foreach ($galleryImages as $index => $imageUrl)
                                    <button
                                        type="button"
                                        data-index="{{ $index }}"
                                        class="thumb-img w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden border transition-all shrink-0 cursor-pointer p-0.5 bg-white {{ $index === 0 ? 'border-emerald-500 ring-1 ring-emerald-500/20 opacity-100 shadow-xs' : 'border-gray-200/90 opacity-70 hover:opacity-100 hover:border-gray-300' }}"
                                        title="View image {{ $index + 1 }}"
                                        aria-label="View image {{ $index + 1 }}"
                                    >
                                        <img src="{{ $imageUrl }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover rounded-lg pointer-events-none" loading="lazy" decoding="async">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Info --}}
                <div class="lg:col-span-3 bg-white rounded-2xl border border-gray-200/80 p-5 sm:p-7 shadow-2xs">
                    <div class="flex items-center gap-2 mb-3">
                        @if (feature_enabled('product_verification_badge'))
                            @if ($product->isVerified())
                                <x-grade-badge :grade="$product->grade->value" />
                                <x-verified-badge />
                            @else
                                <x-badge color="blue">{{ $product->condition->label() }}</x-badge>
                            @endif
                            @if ($product->isWarehoused())
                                <x-verified-badge warehouse />
                            @endif
                        @endif
                        @if ($product->is_negotiable)
                            <x-badge color="gray">Negotiable</x-badge>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">{{ $product->title }}</h1>

                    <div class="flex flex-wrap items-center gap-2 mb-4 text-sm">
                        <div class="inline-flex items-baseline gap-1.5 bg-gray-50 border border-gray-200 rounded-md px-3 py-1.5">
                            <span class="text-gray-400">Price:</span>
                            <span class="font-semibold text-gray-900">${{ number_format($product->price, 2) }}</span>
                        </div>
                        @if ($product->compare_price)
                            <div class="inline-flex items-baseline gap-1.5 bg-gray-50 border border-gray-200 rounded-md px-3 py-1.5">
                                <span class="text-gray-400">Regular Price:</span>
                                <span class="font-semibold text-gray-900">${{ number_format($product->compare_price, 2) }}</span>
                            </div>
                        @endif
                        <div class="inline-flex items-baseline gap-1.5 bg-gray-50 border border-gray-200 rounded-md px-3 py-1.5">
                            <span class="text-gray-400">Status:</span>
                            <span class="font-semibold {{ $product->quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $product->quantity > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                        </div>
                        @if ($product->sku)
                            <div class="inline-flex items-baseline gap-1.5 bg-gray-50 border border-gray-200 rounded-md px-3 py-1.5">
                                <span class="text-gray-400">Product Code:</span>
                                <span class="font-semibold text-gray-900">{{ $product->sku }}</span>
                            </div>
                        @endif
                        @if ($product->brand)
                            <div class="inline-flex items-baseline gap-1.5 bg-gray-50 border border-gray-200 rounded-md px-3 py-1.5">
                                <span class="text-gray-400">Brand:</span>
                                <span class="font-semibold text-gray-900">{{ $product->brand->name }}</span>
                            </div>
                        @endif
                    </div>

                    @if ($product->short_description)
                        <div class="prose prose-sm max-w-none text-gray-600 mb-4 leading-relaxed">
                            {!! $product->short_description !!}
                        </div>
                    @endif

                    @if ($reviewCount > 0)
                        <div class="flex items-center gap-2 mb-4">
                            <x-star-rating :rating="round($averageRating)" />
                            <span class="text-sm text-gray-500">{{ number_format($averageRating, 1) }} ({{ $reviewCount }} {{ Str::plural('review', $reviewCount) }})</span>
                        </div>
                    @endif

                    <div class="flex items-baseline gap-3 mb-6">
                        <span class="text-3xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                        @if ($product->compare_price)
                            <span class="text-base text-gray-400 line-through">${{ number_format($product->compare_price, 2) }}</span>
                            @php
                                $rawSave = (($product->compare_price - $product->price) / $product->compare_price) * 100;
                                $saveStr = number_format($rawSave, 4, '.', '');
                                [$saveWhole, $saveDec] = explode('.', $saveStr);
                                $saveDigit = substr($saveDec, 0, 1);
                                $savePercent = $saveDigit === '0' ? $saveWhole : "{$saveWhole}.{$saveDigit}";
                            @endphp
                            <x-badge color="red">
                                Save {{ $savePercent }}%
                            </x-badge>
                        @endif
                    </div>

                    {{-- Seller card --}}
                    @if (feature_enabled('product_seller_box'))
                        <div class="flex items-center justify-between gap-3 border border-gray-100 rounded-xl p-4 mb-6 bg-white shadow-2xs">
                            <a href="{{ $sellerUrl ?? '#' }}" class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-full bg-amber-50 border border-gray-200 text-amber-700 font-bold flex items-center justify-center flex-shrink-0 overflow-hidden">
                                    @if (!empty($sellerLogoUrl))
                                        <img src="{{ $sellerLogoUrl }}" alt="{{ $sellerName }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
                                    @else
                                        <span>{{ Str::upper(Str::substr($sellerName, 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-sm font-semibold text-gray-900 truncate">{{ $sellerName }}</span>
                                        @if (($isAdminProduct ?? false) || $product->user->isKycApproved() || $product->user->hasActiveSubscription())
                                            <x-verified-badge />
                                        @endif
                                    </div>
                                    <p class="text-xs text-gray-400">
                                        @if ($isAdminProduct ?? false)
                                            Official Platform Store
                                        @else
                                            @if ($sellerReviewCount > 0)
                                                ★ {{ number_format($sellerRating, 1) }}
                                            @endif
                                            @if ($sellerLocation)
                                                · {{ $sellerLocation }}
                                            @endif
                                        @endif
                                    </p>
                                </div>
                            </a>

                            @if (!($isAdminProduct ?? false) && feature_enabled('product_chat_widget'))
                                @auth
                                    @if (auth()->id() !== $product->user_id)
                                        <form method="POST" action="{{ route('chat.start', $product) }}">
                                            @csrf
                                            <x-button type="submit" variant="secondary" size="sm">Contact</x-button>
                                        </form>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    @endif

                    {{-- Purchase actions --}}
                    @if (auth()->check() && !auth()->user()->canShop())
                        <div class="p-3.5 bg-amber-50 border border-amber-200/80 rounded-lg text-xs text-amber-800 font-medium mb-4 flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Purchasing items is restricted to Customer and Store Owner accounts. (Logged in as {{ auth()->user()->role->label() }})</span>
                        </div>
                    @elseif (feature_enabled('product_buy_box'))
                        <form id="product-buy-box-form" method="POST" action="{{ route('cart.add', $product) }}">
                            @csrf
                            <div class="flex items-center gap-3 mb-3">
                                <div class="flex items-center border border-gray-200 rounded-md">
                                    <button type="button" data-qty="decrement" class="px-3 py-2.5 text-gray-500 hover:text-gray-800 cursor-pointer select-none" title="Decrease quantity">&minus;</button>
                                    <input type="number" id="product-buy-qty" name="quantity" value="1" min="1" class="w-12 text-center border-0 focus:ring-0 text-sm">
                                    <button type="button" data-qty="increment" class="px-3 py-2.5 text-gray-500 hover:text-gray-800 cursor-pointer select-none" title="Increase quantity">+</button>
                                </div>
                                <x-button type="submit" id="btn-add-to-cart" :disabled="$product->quantity <= 0" class="btn-add-to-cart flex-1 justify-center cursor-pointer font-bold">
                                    <span class="js-btn-label">Add to Cart</span>
                                </x-button>
                                <x-button type="submit" name="checkout" value="1" variant="dark" :disabled="$product->quantity <= 0" class="flex-1 justify-center cursor-pointer !bg-[#0a1a4a] hover:!bg-[#0f2766]">Buy Now</x-button>
                            </div>
                        </form>
                    @endif

                    @auth
                        <form id="gallery-wishlist-form" method="POST" action="{{ route('wishlist.toggle', $product) }}" class="sr-only" aria-hidden="true">
                            @csrf
                        </form>
                    @endauth

                    <div class="grid grid-cols-2 gap-3 text-sm mb-6">
                        <div class="flex items-center gap-2 text-gray-500">
                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 8h-3V4H3a1 1 0 00-1 1v11a1 1 0 001 1h1m0 0a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0m2-8h4l3 3v5h-2m-9-8v8m0-8H9" /></svg>
                            {{ $product->shipping_type->label() }}{{ $product->shipping_type->value === 'flat_rate' && $product->shipping_flat_rate ? ' ($'.number_format($product->shipping_flat_rate, 2).')' : '' }}
                        </div>
                        <div class="flex items-center gap-2 text-gray-500">
                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Buyer Protection
                        </div>
                        <div class="flex items-center gap-2 text-gray-500">
                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            Secure Payment
                        </div>
                        <div class="flex items-center gap-2 text-gray-500">
                            <svg class="w-4 h-4 text-brand-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            Ships from {{ $sellerLocation ?? 'Openbox' }}
                        </div>
                    </div>

                    <dl class="grid grid-cols-2 gap-y-2 text-sm border-t border-gray-100 pt-4">
                        <dt class="text-gray-400">SKU</dt>
                        <dd class="text-gray-800 font-medium">{{ $product->sku ?? '—' }}</dd>
                        <dt class="text-gray-400">Condition</dt>
                        <dd class="text-gray-800 font-medium">{{ $product->condition->label() }}</dd>
                    </dl>

                    {{-- Listing actions: Report & Block --}}
                    <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500 flex-wrap gap-2">
                        <span>Listing actions:</span>
                        <div class="flex items-center gap-3">
                            @auth
                                <button type="button" onclick="openReportModal()" class="inline-flex items-center gap-1 text-gray-500 hover:text-red-600 font-medium transition-colors cursor-pointer group">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                                    <span>Report</span>
                                </button>
                                @if (auth()->id() !== $product->user_id)
                                    <span class="text-gray-300">|</span>
                                    @if ($isSellerBlocked ?? false)
                                        <form method="POST" action="{{ route('users.unblock', $product->user) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 text-amber-600 hover:text-amber-700 font-medium transition-colors cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                                <span>Unblock seller</span>
                                            </button>
                                        </form>
                                    @else
                                        <button type="button" onclick="openBlockModal()" class="inline-flex items-center gap-1 text-gray-500 hover:text-red-600 font-medium transition-colors cursor-pointer group">
                                            <svg class="w-4 h-4 text-gray-400 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                            <span>Block seller</span>
                                        </button>
                                    @endif
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-red-600 font-medium transition-colors group">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                                    <span>Report</span>
                                </a>
                                <span class="text-gray-300">|</span>
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-gray-500 hover:text-red-600 font-medium transition-colors group">
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                    <span>Block seller</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="mt-12">
            <div class="border-b border-gray-200 flex items-center gap-8 mb-6">
                @if (feature_enabled('product_specifications'))
                    <button type="button" data-tab="specs" class="tab-btn pb-3 text-sm sm:text-base font-semibold border-b-2 border-brand-500 text-brand-600 transition-colors duration-150 cursor-pointer -mb-px">Specification</button>
                @endif
                <button type="button" data-tab="description" class="tab-btn pb-3 text-sm sm:text-base font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-800 hover:border-gray-300 transition-colors duration-150 cursor-pointer -mb-px">Description</button>
                @if (feature_enabled('product_reviews'))
                    <button type="button" data-tab="reviews" class="tab-btn pb-3 text-sm sm:text-base font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-800 hover:border-gray-300 transition-colors duration-150 cursor-pointer -mb-px">Reviews ({{ $reviewCount }})</button>
                @endif
            </div>

            @if (feature_enabled('product_specifications'))
                <div data-tab-content="specs" class="pb-6">
                    <h2 class="text-lg sm:text-xl font-bold text-[#01132d] mb-4">Specification</h2>

                    @php
                        $savedValues = $product->attributeValues->keyBy('attribute_id');
                        $categoryAttributes = $product->category?->attributes ?? collect();

                        if ($categoryAttributes->isNotEmpty()) {
                            $groupedSpecs = $categoryAttributes
                                ->sortBy([
                                    fn ($a, $b) => ($a->group?->sort_order ?? 999) <=> ($b->group?->sort_order ?? 999),
                                    fn ($a, $b) => ($a->pivot?->sort_order ?? $a->sort_order ?? 999) <=> ($b->pivot?->sort_order ?? $b->sort_order ?? 999),
                                ])
                                ->groupBy(fn ($a) => $a->group?->name ?? 'General Specifications');
                        } else {
                            $groupedSpecs = $product->attributeValues
                                ->sortBy([
                                    fn ($a, $b) => ($a->attribute?->group?->sort_order ?? 999) <=> ($b->attribute?->group?->sort_order ?? 999),
                                    fn ($a, $b) => ($a->attribute?->sort_order ?? 999) <=> ($b->attribute?->sort_order ?? 999),
                                ])
                                ->groupBy(fn ($v) => $v->attribute?->group?->name ?? 'General Specifications');
                        }
                    @endphp

                    @if ($groupedSpecs->isEmpty())
                        <div class="text-center py-8 bg-gray-50 rounded-md border border-dashed border-gray-200">
                            <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-gray-500 text-sm font-medium">No specifications listed for this product.</p>
                            <p class="text-gray-400 text-xs mt-1">Specifications can be assigned in the product edit form under Attributes.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($groupedSpecs as $groupName => $items)
                                <div class="bg-white rounded-sm overflow-hidden">
                                    <div class="bg-[#f5f6fc] px-4 py-2.5">
                                        <h3 class="text-[14px] font-bold text-[#3749bb] tracking-tight">{{ $groupName }}</h3>
                                    </div>
                                    <table class="w-full text-left border-collapse text-[13.5px]">
                                        <tbody>
                                            @foreach ($items as $item)
                                                @php
                                                    if ($item instanceof \App\Models\Attribute) {
                                                        $attr = $item;
                                                        $saved = $savedValues->get($attr->id);
                                                        $savedVal = $saved?->displayValue();
                                                        $val = ($savedVal !== null && $savedVal !== '') ? $savedVal : $attr->unit;
                                                    } else {
                                                        $attr = $item->attribute;
                                                        $savedVal = $item->displayValue();
                                                        $val = ($savedVal !== null && $savedVal !== '') ? $savedVal : $attr?->unit;
                                                    }
                                                @endphp
                                                <tr class="hover:bg-[#fafbfe] transition-colors">
                                                    <td class="w-1/3 sm:w-1/4 px-4 py-2.5 text-[#666666] font-normal align-top leading-relaxed">
                                                        {{ $attr?->name ?? 'Specification' }}
                                                    </td>
                                                    <td class="px-4 py-2.5 text-[#111111] font-normal align-top leading-relaxed">
                                                        {{ $val ?: '—' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <div data-tab-content="description" class="py-6 text-gray-700 leading-relaxed hidden">
                @if ($product->description)
                    <div class="prose max-w-none text-sm sm:text-base leading-relaxed">
                        {!! $product->description !!}
                    </div>
                @else
                    <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                        <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        <p class="text-gray-500 text-sm font-medium">No full description provided.</p>
                        <p class="text-gray-400 text-xs mt-1">You can add a full description by editing this product.</p>
                    </div>
                @endif
            </div>

            @if (feature_enabled('product_reviews'))
                <div data-tab-content="reviews" id="reviews" class="py-6 hidden">
                    @php
                        $myReview = auth()->check()
                            ? $product->reviews()->where('reviewer_id', auth()->id())->first()
                            : null;
                        $isOwnProduct = auth()->check() && auth()->id() === $product->user_id;
                    @endphp

                    {{-- Write a review: any logged-in user, once per product --}}
                    <div class="mb-8 rounded-xl border border-gray-100 bg-gray-50/60 p-5">
                        @guest
                            <p class="text-sm text-gray-600">
                                <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:underline">Log in</a> to write a review for this product.
                            </p>
                        @elseif ($isOwnProduct)
                            <p class="text-sm text-gray-500">You can't review your own product.</p>
                        @elseif ($myReview)
                            <p class="text-sm text-gray-600">You reviewed this product
                                @if ($myReview->status === \App\Enums\ReviewStatus::Pending)
                                    — it will show once approved.
                                @endif
                            </p>
                        @else
                            <h3 class="text-sm font-semibold text-gray-900 mb-3">Write a review</h3>
                            <form method="POST" action="{{ route('products.reviews.store', $product) }}" class="space-y-3">
                                @csrf
                                <div>
                                    <div class="flex flex-row-reverse justify-end gap-1 text-gray-300" data-star-input>
                                        @for ($star = 5; $star >= 1; $star--)
                                            <input type="radio" name="rating" id="rating-{{ $star }}" value="{{ $star }}" class="peer sr-only" @checked((int) old('rating') === $star) required>
                                            <label for="rating-{{ $star }}" title="{{ $star }} star{{ $star > 1 ? 's' : '' }}" class="cursor-pointer text-gray-300 hover:text-amber-400 peer-hover:text-amber-400 peer-checked:text-amber-400">
                                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path d="M10 15.27L16.18 19l-1.64-7.03L20 7.24l-7.19-.61L10 0 7.19 6.63 0 7.24l5.46 4.73L3.82 19z" /></svg>
                                            </label>
                                        @endfor
                                    </div>
                                    @error('rating')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <input type="text" name="title" value="{{ old('title') }}" maxlength="150" placeholder="Title (optional)" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
                                    @error('title')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <textarea name="body" rows="4" maxlength="2000" required placeholder="Share your experience with this product" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">{{ old('body') }}</textarea>
                                    @error('body')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                                </div>
                                <x-button type="submit">Submit review</x-button>
                                <p class="text-xs text-gray-400">Reviews are checked before they appear.</p>
                            </form>
                        @endguest
                    </div>

                    @if ($reviewCount > 0)
                        <div class="flex items-center gap-3 mb-6">
                            <x-star-rating :rating="round($averageRating)" />
                            <span class="text-sm text-gray-500">{{ number_format($averageRating, 1) }} out of 5 · {{ $reviewCount }} {{ Str::plural('review', $reviewCount) }}</span>
                        </div>
                    @endif

                    @forelse ($reviews as $review)
                        <div class="py-4 border-b border-gray-50 last:border-0">
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center gap-2">
                                    <x-star-rating :rating="$review->rating" />
                                    <span class="text-sm font-medium text-gray-800">{{ $review->reviewer->name }}</span>
                                </div>
                                <span class="text-xs text-gray-400">{{ $review->created_at->format('M j, Y') }}</span>
                            </div>
                            @if ($review->title)
                                <p class="font-medium text-gray-900 mt-1">{{ $review->title }}</p>
                            @endif
                            <p class="text-sm text-gray-600 mt-1">{{ $review->body }}</p>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm">No reviews yet.</p>
                    @endforelse
                </div>
            @endif
        </div>

        {{-- Similar products --}}
        @if (feature_enabled('product_related_items'))
            @if ($related->isNotEmpty())
                <div class="mt-12">
                    <h2 class="text-lg font-bold text-gray-900 mb-5">Similar Products</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach ($related as $item)
                            <x-product-card
                                :product="$item"
                                :title="$item->title"
                                :price="$item->price"
                                :compare-price="$item->compare_price"
                                :category="$item->category?->name ?? $item->brand?->name ?? 'Electronics'"
                                :brand="$item->brand?->name"
                                :grade="$item->isVerified() ? $item->grade->value : null"
                                :condition="$item->condition->value"
                                :image="$item->primaryImageUrl()"
                                :href="route('products.show', $item)"
                            />
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- More from this seller --}}
            @if ($moreFromSeller->isNotEmpty())
                <div class="mt-12">
                    <h2 class="text-lg font-bold text-gray-900 mb-5">More from {{ $sellerName }}</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach ($moreFromSeller as $item)
                            <x-product-card
                                :product="$item"
                                :title="$item->title"
                                :price="$item->price"
                                :compare-price="$item->compare_price"
                                :category="$item->category?->name ?? $item->brand?->name ?? 'Electronics'"
                                :brand="$item->brand?->name"
                                :grade="$item->isVerified() ? $item->grade->value : null"
                                :condition="$item->condition->value"
                                :image="$item->primaryImageUrl()"
                                :href="route('products.show', $item)"
                            />
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </div>

    {{-- Report Product Modal --}}
    @auth
    <div id="report-product-modal" class="fixed inset-0 z-[9998] hidden overflow-y-auto" aria-labelledby="report-modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900/60 transition-opacity backdrop-blur-xs" onclick="closeReportModal()" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full p-6 relative z-10 border border-gray-100">
                <div class="flex items-start justify-between pb-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-900" id="report-modal-title">Report this listing</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Tell us what is wrong with this product listing.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('products.report', $product) }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Reason for report <span class="text-red-500">*</span></label>
                        <select name="reason" required class="w-full text-sm rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500 py-2.5">
                            <option value="">Select a reason...</option>
                            <option value="Counterfeit or fake item">Counterfeit or fake item</option>
                            <option value="Misleading title, description, or photos">Misleading title, description, or photos</option>
                            <option value="Prohibited, illegal, or unsafe item">Prohibited, illegal, or unsafe item</option>
                            <option value="Defective, damaged, or incorrect condition">Defective, damaged, or incorrect condition</option>
                            <option value="Suspected fraud, scam, or price gouging">Suspected fraud, scam, or price gouging</option>
                            <option value="Other violation or issue">Other violation or issue</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5">Details (Optional)</label>
                        <textarea name="details" rows="3" maxlength="1000" placeholder="Provide any additional details or context that will help our review team..." class="w-full text-sm rounded-lg border-gray-300 focus:border-brand-500 focus:ring-brand-500 placeholder-gray-400"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                        <button type="button" onclick="closeReportModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors shadow-sm cursor-pointer">
                            Submit Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function openReportModal() {
            document.getElementById('report-product-modal')?.classList.remove('hidden');
        }
        function closeReportModal() {
            document.getElementById('report-product-modal')?.classList.add('hidden');
        }
    </script>
    @endauth

    {{-- Block Seller Modal --}}
    @auth
    @if (auth()->id() !== $product->user_id)
    <div id="block-user-modal" class="fixed inset-0 z-[9998] hidden overflow-y-auto" aria-labelledby="block-modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900/60 transition-opacity backdrop-blur-xs" onclick="closeBlockModal()" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full p-6 relative z-10 border border-gray-100">
                <div class="flex items-start justify-between pb-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center text-red-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-900" id="block-modal-title">Block {{ $sellerName }}?</h3>
                            <p class="text-xs text-gray-500 mt-0.5">Hide their products from your catalog.</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeBlockModal()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('users.block', $product->user) }}" class="mt-4 space-y-4">
                    @csrf
                    <p class="text-xs text-gray-600 leading-relaxed">
                        Are you sure you want to block <strong>{{ $sellerName }}</strong>?
                    </p>
                    <ul class="text-xs text-gray-600 space-y-1.5 list-disc pl-5">
                        <li>Their listings will be hidden from your search results and home catalog.</li>
                        <li>You will not be able to message or contact this seller.</li>
                        <li>You can unblock them at any time in your Account settings.</li>
                    </ul>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" onclick="closeBlockModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg transition-colors shadow-sm cursor-pointer">
                            Block Seller
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        function openBlockModal() {
            document.getElementById('block-user-modal')?.classList.remove('hidden');
        }
        function closeBlockModal() {
            document.getElementById('block-user-modal')?.classList.add('hidden');
        }
    </script>
    @endif
    @endauth

    {{-- Product Image Lightbox Modal: Centered Square Size with Side Circular Arrows --}}
    <div
        id="imageLightboxModal"
        class="fixed inset-0 z-[9999] flex items-center justify-center p-4 sm:p-6 bg-white/75 sm:bg-white/80 backdrop-blur-md opacity-0 pointer-events-none transition-opacity duration-200 select-none"
        role="dialog"
        aria-modal="true"
        aria-label="Image gallery lightbox"
    >
        {{-- Close Button (Top Right) --}}
        <button
            type="button"
            id="lightboxCloseBtn"
            class="fixed top-5 right-5 sm:top-8 sm:right-8 z-50 w-11 h-11 rounded-full bg-white hover:bg-gray-100 text-gray-800 shadow-xl border border-gray-200 flex items-center justify-center transition-all hover:scale-110 active:scale-95 cursor-pointer"
            title="Close (Esc)"
            aria-label="Close lightbox"
        >
            <svg class="w-5 h-5 stroke-[2.2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Center of Page: Square Size Modal Image Container --}}
        <div
            id="lightboxSquareCard"
            class="relative w-[92vw] max-w-[540px] aspect-square max-h-[85vh] bg-white rounded-2xl shadow-2xl border border-gray-200/80 p-4 sm:p-5 flex flex-col items-center justify-between select-none"
        >
            {{-- Left Arrow Icon (Bare chevron at red marked area, NO circle) --}}
            @if ($galleryImages->count() > 1)
                <button
                    type="button"
                    id="lightboxPrevBtn"
                    class="absolute -left-6 sm:-left-12 top-1/2 -translate-y-1/2 z-40 text-gray-700 hover:text-black hover:scale-125 transition-transform p-1 cursor-pointer focus:outline-none select-none"
                    title="Previous image (Left Arrow)"
                    aria-label="Previous image"
                >
                    <svg class="w-8 h-8 sm:w-11 sm:h-11 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                {{-- Right Arrow Icon (Bare chevron at red marked area, NO circle) --}}
                <button
                    type="button"
                    id="lightboxNextBtn"
                    class="absolute -right-6 sm:-right-12 top-1/2 -translate-y-1/2 z-40 text-gray-700 hover:text-black hover:scale-125 transition-transform p-1 cursor-pointer focus:outline-none select-none"
                    title="Next image (Right Arrow)"
                    aria-label="Next image"
                >
                    <svg class="w-8 h-8 sm:w-11 sm:h-11 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            @endif

            {{-- Image Counter Badge --}}
            <div class="absolute top-3.5 left-4 z-30">
                <span id="lightboxCounter" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-gray-900/80 text-white shadow-xs">
                    1 / {{ $galleryImages->count() }}
                </span>
            </div>

            {{-- Image Stage with Smooth Slide Animation (Fills upper area) --}}
            <div id="lightboxStage" class="relative flex-1 w-full min-h-0 flex items-center justify-center overflow-hidden cursor-default p-2">
                <img
                    id="lightboxMainImg"
                    src="{{ $product->primaryImageUrl() }}"
                    alt="{{ $product->title }}"
                    class="w-full h-full object-contain transition-all duration-200 select-none pointer-events-none"
                    loading="lazy"
                    decoding="async"
                />
            </div>

            {{-- Bottom Thumbnail Strip (Directly in the bottom of the card) --}}
            @if ($galleryImages->count() > 1)
                <div class="shrink-0 w-fit max-w-[90%] z-30 mt-1 mb-1 flex items-center gap-2 overflow-x-auto px-3 py-1.5 bg-black/60 backdrop-blur-md rounded-xl border border-white/10 shadow-lg no-scrollbar">
                    @foreach ($galleryImages as $index => $imageUrl)
                        <button
                            type="button"
                            data-lightbox-index="{{ $index }}"
                            class="lightbox-thumb-btn w-10 h-10 rounded-lg overflow-hidden border-2 transition-all flex-shrink-0 cursor-pointer {{ $index === 0 ? 'border-brand-500 ring-2 ring-brand-500/40 scale-105 opacity-100' : 'border-transparent opacity-60 hover:opacity-100' }}"
                            title="View image {{ $index + 1 }}"
                        >
                            <img src="{{ $imageUrl }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover pointer-events-none" loading="lazy" decoding="async">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-qty]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = btn.parentElement.querySelector('input[name="quantity"]');
                const value = parseInt(input.value, 10) || 1;
                input.value = btn.dataset.qty === 'increment' ? value + 1 : Math.max(1, value - 1);
            });
        });

        // Immediate Add-to-Cart without page reload
        const buyBoxForm = document.getElementById('product-buy-box-form');
        const addToCartBtn = document.getElementById('btn-add-to-cart');
        if (buyBoxForm && addToCartBtn) {
            buyBoxForm.addEventListener('submit', async function (e) {
                // If clicked "Buy Now", allow normal navigation to checkout
                if (e.submitter && e.submitter.getAttribute('name') === 'checkout') {
                    return;
                }

                e.preventDefault();

                const qtyInput = document.getElementById('product-buy-qty');
                const quantity = parseInt(qtyInput ? qtyInput.value : '1', 10) || 1;
                const label = addToCartBtn.querySelector('.js-btn-label') || addToCartBtn;
                const originalText = label.textContent;

                addToCartBtn.disabled = true;
                label.textContent = 'Adding...';

                try {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    const res = await fetch(buyBoxForm.getAttribute('action'), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': token || ''
                        },
                        body: JSON.stringify({ quantity })
                    });

                    const data = await res.json();

                    if (!res.ok || data.success === false) {
                        if (window.showToast) {
                            window.showToast(data.message || 'Could not add item to cart.', 'error');
                        }
                        label.textContent = originalText;
                        addToCartBtn.disabled = false;
                        return;
                    }

                    // Immediately update cart counter badge in header
                    if (window.updateCartBadge && typeof data.cart_count !== 'undefined') {
                        window.updateCartBadge(data.cart_count);
                    }

                    // Show success feedback immediately
                    if (window.showToast) {
                        window.showToast(data.message || 'Added to your cart.', 'success');
                    }

                    label.textContent = '✓ Added to Cart!';
                    addToCartBtn.classList.add('!bg-emerald-600', '!border-emerald-600');

                    setTimeout(() => {
                        label.textContent = originalText;
                        addToCartBtn.classList.remove('!bg-emerald-600', '!border-emerald-600');
                        addToCartBtn.disabled = false;
                    }, 1500);

                } catch (err) {
                    console.error('Add to cart error:', err);
                    if (window.showToast) {
                        window.showToast('Could not add item to cart. Please try again.', 'error');
                    }
                    label.textContent = originalText;
                    addToCartBtn.disabled = false;
                }
            });
        }

        // Gallery & Lightbox Popup functionality
        const galleryImages = @json($galleryImages);
        let currentImageIndex = 0;

        const mainImgWrapper = document.getElementById('main-img-wrapper');
        const mainImg = document.getElementById('main-img');
        const galleryCounterCurrent = document.getElementById('gallery-counter-current');
        const thumbs = document.querySelectorAll('.thumb-img');

        const lightboxModal = document.getElementById('imageLightboxModal');
        const lightboxMainImg = document.getElementById('lightboxMainImg');
        const lightboxCounter = document.getElementById('lightboxCounter');
        const lightboxCloseBtn = document.getElementById('lightboxCloseBtn');
        const lightboxPrevBtn = document.getElementById('lightboxPrevBtn');
        const lightboxNextBtn = document.getElementById('lightboxNextBtn');
        const lightboxThumbs = document.querySelectorAll('.lightbox-thumb-btn');

        function updateGalleryView(index, animateDirection = null) {
            if (!galleryImages || galleryImages.length === 0) return;
            if (index < 0) index = galleryImages.length - 1;
            if (index >= galleryImages.length) index = 0;
            currentImageIndex = index;

            const targetUrl = galleryImages[currentImageIndex];

            // Update main image on product page
            if (mainImg) {
                if (animateDirection) {
                    const outX = animateDirection === 'next' ? '-18px' : '18px';
                    const inX = animateDirection === 'next' ? '18px' : '-18px';
                    mainImg.style.transition = 'transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease';
                    mainImg.style.opacity = '0';
                    mainImg.style.transform = `translateX(${outX}) scale(0.97)`;

                    setTimeout(() => {
                        mainImg.src = targetUrl;
                        mainImg.style.transformOrigin = 'center center';
                        mainImg.style.transform = `translateX(${inX}) scale(0.97)`;
                        requestAnimationFrame(() => {
                            mainImg.style.opacity = '1';
                            mainImg.style.transform = 'translateX(0) scale(1)';
                        });
                    }, 130);
                } else {
                    mainImg.src = targetUrl;
                    mainImg.style.transition = 'transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease';
                    mainImg.style.opacity = '1';
                    mainImg.style.transform = 'scale(1)';
                    mainImg.style.transformOrigin = 'center center';
                }
            }

            // Update gallery counter chip
            if (galleryCounterCurrent) {
                galleryCounterCurrent.textContent = currentImageIndex + 1;
            }

            // Update thumbnails on product page
            thumbs.forEach((t, i) => {
                if (i === currentImageIndex) {
                    t.classList.remove('border-gray-200/90', 'opacity-70', 'border-transparent', 'opacity-80');
                    t.classList.add('border-emerald-500', 'ring-1', 'ring-emerald-500/20', 'opacity-100', 'shadow-xs');
                    t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                } else {
                    t.classList.remove('border-emerald-500', 'ring-1', 'ring-emerald-500/20', 'opacity-100', 'shadow-xs', 'border-brand-500');
                    t.classList.add('border-gray-200/90', 'opacity-70');
                }
            });

            // Update lightbox modal if open
            if (lightboxMainImg) {
                if (animateDirection) {
                    const outX = animateDirection === 'next' ? '-24px' : '24px';
                    const inX = animateDirection === 'next' ? '24px' : '-24px';
                    lightboxMainImg.style.opacity = '0';
                    lightboxMainImg.style.transform = `translateX(${outX}) scale(0.96)`;

                    setTimeout(() => {
                        lightboxMainImg.src = targetUrl;
                        lightboxMainImg.style.transform = `translateX(${inX}) scale(0.96)`;
                        requestAnimationFrame(() => {
                            lightboxMainImg.style.opacity = '1';
                            lightboxMainImg.style.transform = 'translateX(0) scale(1)';
                        });
                    }, 120);
                } else {
                    lightboxMainImg.src = targetUrl;
                    lightboxMainImg.style.opacity = '1';
                    lightboxMainImg.style.transform = 'translateX(0) scale(1)';
                }
            }

            if (lightboxCounter) {
                lightboxCounter.textContent = `${currentImageIndex + 1} / ${galleryImages.length}`;
            }

            // Update lightbox bottom filmstrip thumbnails
            lightboxThumbs.forEach((tb, i) => {
                if (i === currentImageIndex) {
                    tb.classList.remove('border-transparent', 'opacity-60');
                    tb.classList.add('border-brand-500', 'ring-2', 'ring-brand-500/40', 'scale-105', 'opacity-100');
                    tb.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                } else {
                    tb.classList.remove('border-brand-500', 'ring-2', 'ring-brand-500/40', 'scale-105', 'opacity-100');
                    tb.classList.add('border-transparent', 'opacity-60');
                }
            });
        }

        // Open Lightbox
        function openLightbox(index = currentImageIndex) {
            if (!lightboxModal) return;
            updateGalleryView(index);
            lightboxModal.classList.remove('opacity-0', 'pointer-events-none');
            lightboxModal.classList.add('opacity-100', 'pointer-events-auto');
            document.body.style.overflow = 'hidden';
        }

        // Close Lightbox
        function closeLightbox() {
            if (!lightboxModal) return;
            lightboxModal.classList.remove('opacity-100', 'pointer-events-auto');
            lightboxModal.classList.add('opacity-0', 'pointer-events-none');
            document.body.style.overflow = '';
        }

        // Click opens fullscreen lightbox
        if (mainImgWrapper) {
            mainImgWrapper.addEventListener('click', () => openLightbox(currentImageIndex));
        }

        // Thumbnail hover or click switches main image
        thumbs.forEach((thumb, index) => {
            thumb.addEventListener('mouseenter', () => updateGalleryView(index));
            thumb.addEventListener('click', (e) => {
                e.preventDefault();
                updateGalleryView(index);
            });
        });

        // Fullscreen button opens lightbox
        const galleryFullscreenBtn = document.getElementById('gallery-fullscreen-btn');
        if (galleryFullscreenBtn) {
            galleryFullscreenBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                openLightbox(currentImageIndex);
            });
        }

        // Main gallery prev/next circular arrows (overlaid on image, all breakpoints)
        document.querySelectorAll('.js-gallery-prev').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                updateGalleryView(currentImageIndex - 1, 'prev');
            });
        });
        document.querySelectorAll('.js-gallery-next').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                updateGalleryView(currentImageIndex + 1, 'next');
            });
        });

        // Lightbox buttons
        if (lightboxCloseBtn) lightboxCloseBtn.addEventListener('click', closeLightbox);
        if (lightboxPrevBtn) lightboxPrevBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            updateGalleryView(currentImageIndex - 1, 'prev');
        });
        if (lightboxNextBtn) lightboxNextBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            updateGalleryView(currentImageIndex + 1, 'next');
        });

        // Click outside square card on backdrop closes lightbox
        if (lightboxModal) {
            lightboxModal.addEventListener('click', (e) => {
                if (e.target === lightboxModal) {
                    closeLightbox();
                }
            });
        }

        // Keyboard ArrowLeft / ArrowRight & Escape navigation
        window.addEventListener('keydown', (e) => {
            if (!lightboxModal || lightboxModal.classList.contains('pointer-events-none')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') updateGalleryView(currentImageIndex - 1, 'prev');
            if (e.key === 'ArrowRight') updateGalleryView(currentImageIndex + 1, 'next');
        });

        // Lightbox filmstrip thumbnails click
        lightboxThumbs.forEach((tb) => {
            tb.addEventListener('click', (e) => {
                e.stopPropagation();
                const idx = parseInt(tb.dataset.lightboxIndex, 10);
                const dir = idx > currentImageIndex ? 'next' : 'prev';
                updateGalleryView(idx, dir);
            });
        });

        // Tabs functionality
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('[data-tab-content]');
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tab;
                
                // Reset all buttons
                tabBtns.forEach(b => {
                    b.classList.remove('border-brand-500', 'text-brand-600', 'font-semibold');
                    b.classList.add('border-transparent', 'text-gray-500', 'font-medium');
                });
                // Activate clicked button
                btn.classList.remove('border-transparent', 'text-gray-500', 'font-medium');
                btn.classList.add('border-brand-500', 'text-brand-600', 'font-semibold');

                // Hide all contents
                tabContents.forEach(c => c.classList.add('hidden'));
                // Show target content
                document.querySelector(`[data-tab-content="${target}"]`)?.classList.remove('hidden');
            });
        });

        // Toast after submitting a review or report
        @if (session('status'))
            window.showToast?.(@json(session('status')), 'success');
        @elseif (session('error'))
            window.showToast?.(@json(session('error')), 'error');
        @elseif ($errors->has('rating') || $errors->has('body') || $errors->has('title'))
            window.showToast?.(@json($errors->first('rating') ?: ($errors->first('body') ?: $errors->first('title'))), 'error');
        @endif

        // Open the Reviews tab after submitting a review or following a #reviews link
        if (location.hash === '#reviews' || @json($errors->has('rating') || $errors->has('body') || $errors->has('title'))) {
            document.querySelector('.tab-btn[data-tab="reviews"]')?.click();
            document.getElementById('reviews')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    </script>
@endsection
