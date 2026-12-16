<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summer Drop Collection 2026 - Collection Trend</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600;1,800;1,900&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,600;1,700&family=Caveat:wght@700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#0284C7',
                            sky: '#38BDF8',
                            skyLight: '#E0F2FE',
                            yellow: '#FACC15',
                            red: '#EF4444',
                            redDark: '#DC2626',
                            coral: '#FF4D4D',
                            dark: '#111111',
                            orange: '#FF5722',
                            grayBg: '#F8FAFC'
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        handwritten: ['Caveat', 'cursive'],
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased selection:bg-brand-sky selection:text-white flex flex-col min-h-screen">

    @php
        $currentUser = Auth::user();
        $displayName = $currentUser->name ?? session('user_name') ?? null;
        $currentEmail = session('user_email', $currentUser->email ?? '');
        $currentUserId = session('user_id', $currentUser->id ?? '');
        $isAuthenticated = Auth::check()
            || !empty($displayName)
            || !empty($currentEmail)
            || !empty($currentUserId);
        $userAvatarUrl = (!empty($currentUser?->avatar))
            ? asset('storage/' . $currentUser->avatar)
            : session('user_avatar');
        $userInitial = mb_substr($displayName ?: 'U', 0, 1);
    @endphp

    <!-- 1. Top Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-2.5 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20 gap-1 sm:gap-2">

                <!-- Left: Hamburger & Navigation Links -->
                <div class="flex items-center space-x-2 sm:space-x-4 lg:space-x-8 shrink-0">
                    <button id="mobileMenuBtn" type="button" class="lg:hidden text-gray-700 hover:text-brand-blue p-1.5 sm:p-2 rounded-lg hover:bg-gray-100 transition" aria-label="Toggle navigation menu">
                        <i class="fa-solid fa-bars text-lg sm:text-xl"></i>
                    </button>

                    <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-700">
                        <a href="{{ route('home') }}" class="hover:text-brand-blue transition">Home</a>
                        <a href="{{ route('summer.drop') }}" class="text-brand-blue font-bold transition">Summer Drop</a>
                        <a href="{{ route('shop') }}" class="hover:text-brand-blue transition">Shop</a>
                        <a href="{{ route('collections') }}" class="hover:text-brand-blue transition">Collections</a>
                        <a href="{{ route('contact') }}" class="hover:text-brand-blue transition">Contact</a>
                        <a href="{{ route('about') }}" class="hover:text-brand-blue transition">About</a>
                    </nav>
                </div>

                <!-- Center: Brand Logo -->
                <div class="flex-1 flex justify-center lg:flex-none min-w-0">
                    <a href="{{ route('home') }}" class="text-base sm:text-2xl lg:text-3xl font-serif italic font-extrabold tracking-tight text-gray-900 group flex items-center gap-1 truncate">
                        <span class="text-brand-blue group-hover:text-brand-sky transition truncate">Collection</span>
                        <span class="hidden sm:inline-block text-gray-800 font-sans font-black tracking-widest text-xs uppercase bg-yellow-300 px-1.5 py-0.5 rounded shadow-sm">TREND</span>
                    </a>
                </div>

                <!-- Right: Account / Login-Signup & Action Icons -->
                <div class="flex items-center space-x-1 sm:space-x-3 shrink-0">
                    <div class="flex items-center gap-1 sm:gap-2 border-r border-gray-200 pr-2 sm:pr-4 mr-0.5 sm:mr-1">
                        @if($isAuthenticated)
                            <a href="{{ route('account') }}" title="My Account - កែប្រែព័ត៌មានផ្ទាល់ខ្លួន"
                               class="flex items-center gap-1.5 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-2 sm:px-3 py-1 sm:py-1.5 rounded-full transition">
                                @if($userAvatarUrl)
                                    <img src="{{ $userAvatarUrl }}" alt="{{ $displayName }}" class="w-5 h-5 sm:w-6 sm:h-6 rounded-full object-cover border border-brand-blue bg-white">
                                @else
                                    <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-brand-blue text-white text-[10px] sm:text-xs font-bold flex items-center justify-center uppercase">
                                        {{ $userInitial }}
                                    </span>
                                @endif
                                <span class="hidden sm:inline text-xs font-bold text-gray-900 max-w-[120px] truncate">
                                    {{ $displayName ?? 'Member' }}
                                </span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-[10px] sm:text-xs font-semibold text-gray-500 hover:text-brand-red px-1.5 sm:px-2.5 py-1 sm:py-1.5 rounded-lg hover:bg-red-50 transition">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-xs font-bold text-gray-700 hover:text-brand-blue px-2 sm:px-3 py-2 rounded-lg hover:bg-gray-100 transition whitespace-nowrap">
                                Sign In
                            </a>
                            <a href="{{ route('signup') }}" class="text-xs font-bold bg-[#0284C7] text-white px-4 py-2 rounded-full hover:bg-sky-600 transition shadow-sm whitespace-nowrap">
                                Sign Up
                            </a>
                        @endif
                    </div>

                    <button id="searchToggle" type="button" class="text-gray-700 hover:text-brand-blue p-1.5 sm:p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass text-base sm:text-xl"></i>
                    </button>

                    <button id="wishlistBtn" type="button" class="text-gray-700 hover:text-brand-red p-1.5 sm:p-2 rounded-full hover:bg-red-50 transition relative" aria-label="Wishlist">
                        <i class="fa-regular fa-heart text-base sm:text-xl"></i>
                        <span id="wishlistCount" class="absolute -top-0.5 -right-0.5 bg-brand-red text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center shadow-xs">0</span>
                    </button>

                    <button id="cartBtn" type="button" class="text-gray-700 hover:text-brand-blue p-1.5 sm:p-2 rounded-full hover:bg-sky-50 transition relative" aria-label="Cart">
                        <i class="fa-solid fa-bag-shopping text-base sm:text-xl"></i>
                        <span id="cartCount" class="absolute -top-0.5 -right-0.5 bg-brand-red text-white text-[10px] font-extrabold w-4 h-4 rounded-full flex items-center justify-center shadow-xs">0</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Hidden Mobile Navigation Drawer -->
        <div id="mobileMenu" class="hidden lg:hidden bg-white border-b border-gray-200 px-4 pt-2 pb-6 space-y-3 shadow-xl transition-all">
            <a href="{{ route('home') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Home</a>
            <a href="{{ route('summer.drop') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Summer Drop</a>
            <a href="{{ route('shop') }}" class="block py-2 text-base font-bold text-brand-blue border-b border-gray-100">Shop</a>
            <a href="{{ route('collections') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Collections</a>
            <a href="{{ route('contact') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">Contact</a>
            <a href="{{ route('about') }}" class="block py-2 text-base font-semibold text-gray-800 hover:text-brand-blue border-b border-gray-100">About</a>
        </div>

        <!-- Search Overlay Input Form + Live Search Results -->
        <div id="searchBar" class="hidden border-t border-gray-100 bg-sky-50 px-4 py-3 transition-all">
            <div class="max-w-3xl mx-auto">
                <form id="searchForm" action="{{ route('shop') }}" method="GET" class="flex items-center bg-white rounded-full px-4 py-2 shadow-inner border border-gray-200">
                    <i class="fa-solid fa-magnifying-glass text-gray-400 mr-3"></i>
                    <input id="searchInput" type="text" name="search" autocomplete="off" placeholder="Search summer dresses, hats, sunglasses..." class="w-full text-sm outline-none bg-transparent text-gray-800 placeholder-gray-400">
                    <button id="clearSearchBtn" type="button" class="hidden text-gray-400 hover:text-gray-600 px-2 text-xs" title="Clear">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <button type="submit" class="text-xs bg-brand-blue text-white font-bold px-4 py-1.5 rounded-full hover:bg-sky-600 transition">Search</button>
                </form>

                <div id="searchResultsBox" class="hidden mt-2 bg-white rounded-2xl shadow-xl border border-gray-100 p-3 max-h-80 overflow-y-auto">
                    <div class="flex items-center justify-between px-2 pb-2 border-b border-gray-100 text-xs text-gray-500">
                        <span class="font-bold">Matching Summer Items</span>
                        <a id="searchShopAllLink" href="{{ route('shop') }}" class="text-brand-blue font-bold hover:underline">View all in Shop →</a>
                    </div>
                    <div id="searchResultsList" class="divide-y divide-gray-100 mt-1"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Summer Drop Hero Banner Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <div class="relative rounded-3xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 p-8 sm:p-14 text-white overflow-hidden shadow-xl border border-orange-200">
            <div class="absolute -right-10 -bottom-10 w-96 h-96 bg-white/10 rounded-full blur-2xl"></div>
            <div class="absolute left-1/3 -top-10 w-64 h-64 bg-yellow-300/20 rounded-full blur-3xl"></div>

            <div class="relative z-10 max-w-2xl space-y-4">
                <h1 class="text-4xl sm:text-6xl font-serif italic font-extrabold tracking-tight leading-tight drop-shadow-md">
                    Fresh Styles <span class="text-yellow-300 not-italic font-sans font-black">For The Sunshine Season</span>
                </h1>
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="button" onclick="openCheckoutFlow('cart')" class="bg-brand-yellow text-gray-900 font-extrabold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-lg hover:bg-yellow-400 transition flex items-center gap-2">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span>SHOPPING CART</span>
                    </button>
                    <button type="button" onclick="openCheckoutFlow('history')" class="bg-white/15 hover:bg-white/25 backdrop-blur-xs text-white font-extrabold text-xs uppercase tracking-wider px-5 py-3 rounded-full border border-white/30 transition flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span>ORDER HISTORY (<span id="heroHistoryCount">0</span>)</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Grid Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1 w-full">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-3xl sm:text-4xl font-serif italic font-extrabold text-gray-900">Trending Summer Items</h2>
                <p id="activeFilterSummary" class="text-xs text-gray-500 font-medium mt-1"></p>
            </div>
        </div>

        <div id="summerProductsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
    </section>

    <!-- Footer -->
    <footer class="bg-brand-dark text-white mt-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-gray-800">
                <div class="space-y-3">
                    <div class="text-2xl font-black">CollectionTrend</div>
                    <p class="text-xs text-gray-400">Latest Fashion & Lifestyle for your modern vibe.</p>
                </div>
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider mb-4 text-orange-400">Quick Links</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('shop') }}" class="hover:text-white transition">Shop</a></li>
                        <li><a href="{{ route('summer.drop') }}" class="hover:text-white transition">Summer Drop</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider mb-4 text-orange-400">Categories</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li><a href="{{ route('shop') }}?category=fashion" class="hover:text-white transition">Fashion</a></li>
                        <li><a href="{{ route('shop') }}?category=dresses" class="hover:text-white transition">Dresses</a></li>
                        <li><a href="{{ route('shop') }}?category=hats" class="hover:text-white transition">Summer Caps</a></li>
                        <li><a href="{{ route('shop') }}?category=accessories" class="hover:text-white transition">Accessories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider mb-3 text-orange-400">Newsletter</h4>
                    <p class="text-xs text-gray-400 mb-3">Get the latest updates, offers and style tips.</p>
                    <form id="newsletterForm" class="flex items-center bg-gray-900 rounded-full border border-gray-800 p-1">
                        <input type="email" required placeholder="Your email address" class="w-full bg-transparent text-xs text-white px-3 outline-none">
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-full text-xs font-bold transition">→</button>
                    </form>
                </div>
            </div>
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500">
                <p>© 2026 CollectionTrend. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 sm:mt-0">
                    <a href="#" class="hover:underline">Privacy Policy</a>
                    <a href="#" class="hover:underline">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cart / Checkout / Order Confirmation / Order History Modal -->
    <div id="checkoutFlowModal" class="fixed inset-0 z-50 hidden items-center justify-center p-2 sm:p-5">
        <div id="checkoutFlowBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>
        <div class="relative bg-[#F8FAFC] rounded-3xl max-w-5xl w-full max-h-[92vh] flex flex-col shadow-2xl z-10 overflow-hidden border border-gray-100">
            <div class="no-print bg-white px-5 sm:px-8 py-4 border-b border-gray-200/80 flex flex-wrap items-center justify-between gap-3">
                <button id="backToShopBtn" type="button" class="text-xs sm:text-sm font-semibold text-gray-700 hover:text-gray-900 flex items-center gap-2 transition">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    <span>Back to Summer Drop</span>
                </button>

                <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs font-bold">
                    <button type="button" data-step="cart" class="flow-step-btn px-4 py-2 rounded-full bg-[#0284C7] text-white shadow-xs transition">Shopping Cart</button>
                    <span class="text-gray-300 hidden sm:inline">→</span>
                    <button type="button" data-step="checkout" class="flow-step-btn px-4 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition">Checkout</button>
                    <span class="text-gray-300 hidden sm:inline">→</span>
                    <button type="button" data-step="confirm" class="flow-step-btn px-4 py-2 rounded-full bg-gray-100 text-gray-600 hover:bg-gray-200 transition">Order Confirmation</button>
                    <button type="button" data-step="history" class="flow-step-btn px-4 py-2 rounded-full bg-[#FEF3C7] text-[#B45309] hover:bg-[#FDE68A] transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-clock-rotate-left text-[11px]"></i>
                        <span>Order History (<span id="flowHistoryCount">0</span>)</span>
                    </button>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto p-4 sm:p-7">
                <!-- STEP 1: CART -->
                <div id="stepPanelCart" class="space-y-6">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-serif italic font-black text-gray-900">Shopping Cart</h2>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Review your items, update quantities, or remove items before checkout.</p>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <div id="cartItemsContainer" class="lg:col-span-8 space-y-4"></div>
                        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-gray-100 shadow-xs space-y-4">
                            <h3 class="text-xl font-black text-gray-900 pb-3 border-b border-gray-100">Cart Totals</h3>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500 font-medium">Subtotal</span>
                                <span id="cartRawSubtotal" class="font-bold text-gray-900">$0.00</span>
                            </div>
                            <div id="cartDiscountRow" class="hidden items-center justify-between text-xs text-emerald-600 font-bold">
                                <span>Promo Discount (20%)</span>
                                <span id="cartDiscountAmount">-$0.00</span>
                            </div>
                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-base font-extrabold text-gray-900">Grand Total</span>
                                <span id="cartGrandTotal" class="text-2xl font-black text-[#0284C7]">$0.00</span>
                            </div>
                            <button id="proceedToCheckoutBtn" type="button" class="w-full py-3.5 rounded-2xl bg-[#0284C7] hover:bg-[#0369A1] text-white font-extrabold text-xs uppercase tracking-wider shadow-md transition flex items-center justify-center gap-2 mt-2">
                                <span>PROCEED TO CHECKOUT</span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </button>
                            <button id="clearCartBtn" type="button" class="w-full py-2 rounded-xl text-xs font-bold text-gray-400 hover:text-red-500 transition">Clear Cart</button>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: CHECKOUT -->
                <div id="stepPanelCheckout" class="hidden space-y-6">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-serif italic font-black text-gray-900">Checkout</h2>
                        <p class="text-xs sm:text-sm text-gray-500 mt-1">Enter your shipping details and apply promo code if available.</p>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <form id="checkoutForm" class="lg:col-span-7 bg-white rounded-3xl p-6 border border-gray-100 shadow-xs space-y-4" novalidate>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Full Name *</label>
                                <input id="custName" type="text" placeholder="Your full name" value="{{ $displayName ?? '' }}" class="w-full text-sm border border-gray-200 rounded-xl px-4 py-2.5 outline-none focus:border-[#0284C7]">
                                <p id="errName" class="hidden text-xs text-red-500 font-semibold mt-1">Please enter your full name.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Phone Number *</label>
                                <input id="custPhone" type="tel" placeholder="012 345 678" class="w-full text-sm border border-gray-200 rounded-xl px-4 py-2.5 outline-none focus:border-[#0284C7]">
                                <p id="errPhone" class="hidden text-xs text-red-500 font-semibold mt-1">Please enter a valid phone number.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Delivery Address *</label>
                                <input id="custAddress" type="text" placeholder="Street, City, Country" class="w-full text-sm border border-gray-200 rounded-xl px-4 py-2.5 outline-none focus:border-[#0284C7]">
                                <p id="errAddress" class="hidden text-xs text-red-500 font-semibold mt-1">Please enter your delivery address.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Promo Code (Optional)</label>
                                <div class="flex gap-2">
                                    <input id="promoInput" type="text" placeholder="SUMMER2026" class="flex-1 text-sm border border-gray-200 rounded-xl px-4 py-2.5 outline-none focus:border-[#0284C7] uppercase">
                                    <button id="applyPromoBtn" type="button" class="px-4 py-2.5 rounded-xl bg-sky-50 text-[#0284C7] font-bold text-xs hover:bg-sky-100 transition">Apply</button>
                                </div>
                                <p id="promoMsg" class="hidden text-xs font-bold mt-1"></p>
                            </div>
                        </form>

                        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-gray-100 shadow-xs space-y-4">
                            <h3 class="text-lg font-black text-gray-900 pb-3 border-b border-gray-100">Order Summary</h3>
                            <div id="checkoutSummaryItems" class="space-y-2 max-h-48 overflow-y-auto text-xs"></div>
                            <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                                <span class="text-sm font-bold text-gray-700">Total to Pay</span>
                                <span id="checkoutTotalDisplay" class="text-xl font-black text-[#0284C7]">$0.00</span>
                            </div>
                            <button id="placeOrderBtn" type="button" class="w-full py-3.5 rounded-2xl bg-[#0284C7] hover:bg-[#0369A1] text-white font-extrabold text-xs uppercase tracking-wider shadow-md transition">Confirm Order</button>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: ORDER CONFIRMATION + PAYMENT GATEWAY -->
                <div id="stepPanelConfirm" class="hidden">
                    <div id="orderConfirmContent" class="max-w-4xl mx-auto space-y-5">
                        <div class="bg-white rounded-3xl p-8 text-center border border-gray-100">
                            <p class="text-xs text-gray-500">No recent order confirmation yet.</p>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: ORDER HISTORY -->
                <div id="stepPanelHistory" class="hidden space-y-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-3xl sm:text-4xl font-serif italic font-black text-gray-900">Order History</h2>
                            <p class="text-xs sm:text-sm text-gray-500 mt-1">Single daily invoice per customer — same-day orders are combined into one invoice card for each customer.</p>
                        </div>
                    </div>
                    <div id="ordersListContainer" class="space-y-4"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wishlist Modal -->
    <div id="wishlistModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <div id="wishlistBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-3xl max-w-lg w-full max-h-[80vh] flex flex-col shadow-2xl z-10 overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-heart text-brand-red text-lg"></i>
                    <h3 class="font-black text-base text-gray-900">Favorite / Wishlist</h3>
                </div>
                <button id="closeWishlistBtn" type="button" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-700" aria-label="Close wishlist">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div id="wishlistItemsContainer" class="flex-1 overflow-y-auto p-5 space-y-3"></div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toastNotice" class="fixed bottom-5 right-5 z-50 hidden bg-brand-dark text-white text-xs font-bold px-4 py-3 rounded-2xl shadow-xl items-center gap-2">
        <i id="toastIcon" class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
        <span id="toastText">Updated!</span>
    </div>

    <script>
        const IS_LOGGED_IN = @json($isAuthenticated);
        const LOGIN_URL = "{{ route('login') }}";
        const SHOP_BASE_URL = "{{ route('shop') }}";
        const CHECKOUT_API_URL = "{{ route('checkout.store') }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";
        const KHQR_IMAGE_URL = "{{ asset('images/qr.png') }}";
        const KHR_RATE = 4100;

        const STORAGE_KEYS = {
            cart: 'ct_shop_cart_v1',
            wishlist: 'ct_shop_wishlist_v1',
            ratings: 'ct_shop_ratings_v1',
            swatches: 'ct_shop_swatches_v1',
            sizes: 'ct_shop_sizes_v1',
            orders: 'ct_shop_orders_v1',
            stockOverrides: 'ct_shop_stock_overrides_v1',
        };

        const COLOR_OPTIONS = [
            { hex: '#FACC15', name: 'Yellow' },
            { hex: '#38BDF8', name: 'Sky' },
            { hex: '#111111', name: 'Black' },
            { hex: '#FB7185', name: 'Coral' },
            { hex: '#10B981', name: 'Emerald' },
        ];

        const SIZE_OPTIONS = ['S', 'M', 'L', 'XL'];

        const DEFAULT_SUMMER_PRODUCTS = [
            {
                id: 101,
                name: 'Yellow Summer Dress',
                category: 'dresses',
                price: 49.99,
                old_price: 69.99,
                badge: 'HOT DROP',
                rating: 5,
                reviews: 142,
                image: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400',
                stock: 16,
            },
            {
                id: 102,
                name: 'Classic Straw Sun Hat',
                category: 'hats',
                price: 24.99,
                old_price: null,
                badge: 'SUMMER SPECIAL',
                rating: 4.5,
                reviews: 96,
                image: 'https://i.pinimg.com/736x/5d/68/df/5d68df8292e769e09293ef0fcfb12df8.jpg',
                stock: 22,
            },
            {
                id: 103,
                name: 'Retro Aviator Sunglasses',
                category: 'accessories',
                price: 39.99,
                old_price: 55.00,
                badge: 'LIMITED',
                rating: 5,
                reviews: 210,
                image: 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400',
                stock: 14,
            },
            {
                id: 104,
                name: 'Breezy Linen Shorts',
                category: 'shorts',
                price: 29.99,
                old_price: 42.99,
                badge: '-30%',
                rating: 4,
                reviews: 64,
                image: 'https://i.pinimg.com/736x/45/31/d9/4531d9ab5537cb330a8ce4c2b2dadee5.jpg',
                stock: 19,
            },
        ];

        const summerProductsList = DEFAULT_SUMMER_PRODUCTS.map((p) => ({ ...p }));
        const productsMap = new Map();

        let searchQuery = '';
        let promoDiscountRate = 0;
        let currentFlowStep = 'cart';
        let pendingPaymentOrder = null;
        let lastConfirmedOrder = null;
        let qrTimerInterval = null;

        let cart = loadJson(STORAGE_KEYS.cart, []);
        let wishlist = loadJson(STORAGE_KEYS.wishlist, []);
        let ratings = loadJson(STORAGE_KEYS.ratings, {});
        let swatches = loadJson(STORAGE_KEYS.swatches, {});
        let prodSizes = loadJson(STORAGE_KEYS.sizes, {});
        let orders = loadJson(STORAGE_KEYS.orders, []).filter((o) => Boolean(o && o.isPaid === true));
        saveJson(STORAGE_KEYS.orders, orders);

        let stockOverrides = {};
        saveJson(STORAGE_KEYS.stockOverrides, stockOverrides);

        function loadJson(key, fallback) {
            try {
                const raw = localStorage.getItem(key);
                return raw ? JSON.parse(raw) : fallback;
            } catch {
                return fallback;
            }
        }

        function saveJson(key, value) {
            try {
                localStorage.setItem(key, JSON.stringify(value));
            } catch {}
        }

        function showToast(message, isError = false) {
            const toast = document.getElementById('toastNotice');
            const text = document.getElementById('toastText');
            const icon = document.getElementById('toastIcon');
            if (!toast || !text) return;
            text.textContent = message;
            if (icon) {
                icon.className = isError
                    ? 'fa-solid fa-circle-xmark text-rose-400 text-sm'
                    : 'fa-solid fa-circle-check text-emerald-400 text-sm';
            }
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 3000);
        }

        function requireAuthForPurchase(actionText = 'make a purchase') {
            showToast(`Please Sign In or Sign Up first to ${actionText}.`);
            setTimeout(() => {
                window.location.href = LOGIN_URL;
            }, 900);
        }

        function colorNameFromHex(hex) {
            const found = COLOR_OPTIONS.find((c) => c.hex.toLowerCase() === String(hex).toLowerCase());
            return found ? found.name : 'Yellow';
        }

        function getOverrideKeyForProduct(prod) {
            return `prod_${String(prod.id)}`;
        }

        function getEffectiveStock(prod) {
            if (!prod) return null;
            const prodKey = getOverrideKeyForProduct(prod);
            if (Object.prototype.hasOwnProperty.call(stockOverrides, prodKey)) {
                return Math.max(0, Number(stockOverrides[prodKey]));
            }
            if (Object.prototype.hasOwnProperty.call(stockOverrides, prod.uid)) {
                return Math.max(0, Number(stockOverrides[prod.uid]));
            }
            if (prod.stock !== null && Number.isFinite(prod.stock)) {
                return Math.max(0, prod.stock);
            }
            return null;
        }

        function getMaxStockForProduct(prodOrUid) {
            const prod = typeof prodOrUid === 'string' ? productsMap.get(prodOrUid) : prodOrUid;
            if (!prod) return null;
            const eff = getEffectiveStock(prod);
            if (eff !== null && Number.isFinite(eff)) return Math.max(0, eff);
            if (prod.explicitOutOfStock) return 0;
            return null;
        }

        function getTotalCartQtyForProductId(prodId) {
            const cleanTarget = String(prodId ?? '').replace(/^(summer_|home_|new_|all_|item_|prod_)/i, '');
            return cart.reduce((sum, item) => {
                const itemCleanId = String(item.id ?? item.uid ?? '').replace(/^(summer_|home_|new_|all_|item_|prod_)/i, '');
                return itemCleanId === cleanTarget ? sum + (Number(item.qty) || 0) : sum;
            }, 0);
        }

        function isProductOutOfStock(prod) {
            if (!prod) return false;
            const effStock = getEffectiveStock(prod);
            if (effStock !== null) {
                return effStock <= 0;
            }
            return Boolean(prod.explicitOutOfStock);
        }

        function getStockBadgeInfo(prod) {
            const out = isProductOutOfStock(prod);
            if (out) {
                return {
                    label: 'OUT OF STOCK',
                    cls: 'bg-red-600 text-white',
                };
            }
            const rawBadge = String(prod.badge || '').trim();
            if (!rawBadge) {
                return {
                    label: 'IN STOCK',
                    cls: 'bg-brand-dark text-white',
                };
            }
            return {
                label: rawBadge,
                cls: 'bg-brand-dark text-white',
            };
        }

        function normalizeProduct(raw, prefix = 'summer') {
            const id = String(raw.id ?? raw.uid ?? `${prefix}_${Math.random().toString(36).slice(2, 8)}`);
            const uid = `${prefix}_${id}`;
            const name = raw.name || raw.title || 'Summer Item';
            const priceNum = Number(raw.price);
            const price = Number.isFinite(priceNum) ? priceNum : 0;

            const oldPriceNum = Number(raw.old_price ?? raw.oldPrice);
            const oldPrice = (Number.isFinite(oldPriceNum) && oldPriceNum > price) ? oldPriceNum : null;

            const rawImg = String(raw.image || '');
            const image = (rawImg.startsWith('http') || rawImg.startsWith('data:image') || rawImg.startsWith('/') || rawImg.startsWith('storage'))
                ? (rawImg.startsWith('storage') ? `/${rawImg}` : rawImg)
                : 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400';

            const statusStr = String(raw.status ?? raw.stock_status ?? '').toLowerCase().trim();
            const badgeStr = String(raw.badge ?? '').toLowerCase().trim();
            const stockRaw = raw.stock ?? raw.quantity ?? raw.qty_available ?? null;
            const stockNum = (stockRaw !== null && stockRaw !== '' && Number.isFinite(Number(stockRaw)))
                ? Number(stockRaw)
                : null;

            const explicitOutOfStock = statusStr === 'out_of_stock'
                || statusStr === 'out of stock'
                || badgeStr === 'out of stock'
                || badgeStr === 'out_of_stock';

            const badge = raw.badge || 'IN STOCK';
            const category = raw.category || 'fashion';
            const categoryLower = String(category).toLowerCase().trim();
            const baseRating = Math.max(1, Math.min(5, Math.round(Number(raw.rating) || 5)));
            const reviews = Number(raw.reviews ?? raw.reviews_count) || 100;

            return {
                uid,
                id,
                name,
                price,
                oldPrice,
                image,
                badge,
                category,
                categoryLower,
                baseRating,
                reviews,
                stock: stockNum,
                explicitOutOfStock,
            };
        }

        function registerProducts(list, prefix = 'summer') {
            return list.map((item) => {
                const prod = normalizeProduct(item, prefix);
                productsMap.set(prod.uid, prod);
                return prod;
            });
        }

        function getEffectiveRating(prod) {
            const custom = Number(ratings[prod.uid]);
            if (Number.isFinite(custom) && custom >= 1 && custom <= 5) return custom;
            return prod.baseRating;
        }

        function getSelectedColor(uid) {
            return swatches[uid] || COLOR_OPTIONS[0].hex;
        }

        function getSelectedSize(uid) {
            const sz = String(prodSizes[uid] || 'M').toUpperCase();
            return SIZE_OPTIONS.includes(sz) ? sz : 'M';
        }

        function getSelectedSizeValue(val) {
            const up = String(val || 'M').toUpperCase();
            return SIZE_OPTIONS.includes(up) ? up : 'M';
        }

        function renderStarsHtml(uid, currentRating) {
            let html = '';
            for (let star = 1; star <= 5; star++) {
                const active = star <= currentRating;
                html += `
                    <button type="button"
                        class="rating-star text-amber-400 hover:scale-125 transition focus:outline-none"
                        data-uid="${uid}"
                        data-star="${star}"
                        aria-label="Rate ${star} out of 5 stars"
                        title="Rate ${star} stars">
                        <i class="${active ? 'fa-solid' : 'fa-regular'} fa-star"></i>
                    </button>
                `;
            }
            return html;
        }

        function renderSwatchesHtml(uid) {
            const activeColor = getSelectedColor(uid);
            return `
                <div class="flex items-center gap-1.5 mb-2">
                    ${COLOR_OPTIONS.map((opt) => {
                        const selected = opt.hex.toLowerCase() === activeColor.toLowerCase();
                        return `
                            <button type="button"
                                class="color-swatch w-3.5 h-3.5 rounded-full transition ${selected ? 'ring-2 ring-offset-1 ring-brand-dark scale-110' : 'opacity-80 hover:opacity-100'}"
                                style="background-color: ${opt.hex}"
                                data-uid="${uid}"
                                data-color="${opt.hex}"
                                aria-label="Select color ${opt.name}"
                                title="${opt.name}">
                            </button>
                        `;
                    }).join('')}
                </div>
            `;
        }

        function renderSizesHtml(uid) {
            const activeSize = getSelectedSize(uid);
            return `
                <div class="flex items-center gap-1 mb-2.5 flex-wrap">
                    ${SIZE_OPTIONS.map((sz) => {
                        const selected = sz === activeSize;
                        return `
                            <button type="button"
                                class="size-option-btn px-1.5 py-0.5 rounded text-[10px] font-extrabold border transition ${selected ? 'bg-brand-dark text-white border-brand-dark' : 'bg-gray-50 text-gray-700 border-gray-200 hover:border-gray-400'}"
                                data-uid="${uid}"
                                data-size="${sz}">
                                ${sz}
                            </button>
                        `;
                    }).join('')}
                </div>
            `;
        }

        function isFavorite(uid) {
            return wishlist.some((w) => w.uid === uid);
        }

        function renderProductCard(prod) {
            const fav = isFavorite(prod.uid);
            const currentRating = getEffectiveRating(prod);
            const isCustomRated = Boolean(ratings[prod.uid]);
            const displayReviews = prod.reviews + (isCustomRated ? 1 : 0);
            const outOfStock = isProductOutOfStock(prod);
            const badgeInfo = getStockBadgeInfo(prod);
            const maxStock = getMaxStockForProduct(prod);

            const btnClass = outOfStock
                ? 'w-full py-2.5 bg-gray-200 text-gray-500 rounded-xl text-xs font-bold cursor-not-allowed flex items-center justify-center gap-1.5'
                : 'add-to-cart-btn w-full py-2.5 bg-brand-dark text-white rounded-xl text-xs font-bold hover:bg-orange-500 transition flex items-center justify-center gap-1.5 shadow';

            return `
                <div class="bg-white rounded-3xl p-3 sm:p-4 shadow-sm border border-gray-100 flex flex-col justify-between group/card hover:shadow-md transition" data-uid="${prod.uid}" data-category="${prod.categoryLower}">
                    <div class="relative overflow-hidden rounded-2xl bg-gray-50 border border-gray-100 mb-3 h-56 sm:h-64 w-full p-2 flex items-center justify-center">
                        <span class="absolute top-3 left-3 ${badgeInfo.cls} text-[10px] font-black uppercase px-2.5 py-1 rounded-full z-10 max-w-[130px] truncate shadow-xs">
                            ${badgeInfo.label}
                        </span>
                        <button type="button"
                            class="wishlist-toggle-btn absolute top-3 right-3 w-8 h-8 bg-white/95 hover:bg-white rounded-full flex items-center justify-center ${fav ? 'text-red-500' : 'text-gray-600 hover:text-red-500'} shadow transition z-10"
                            data-uid="${prod.uid}"
                            aria-label="Toggle favorite">
                            <i class="${fav ? 'fa-solid' : 'fa-regular'} fa-heart"></i>
                        </button>
                        <img src="${prod.image}" alt="${prod.name}" class="w-full h-full object-contain ${outOfStock ? 'opacity-75' : 'group-hover/card:scale-105'} transition duration-500">
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-1 mb-0.5">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-orange-500 truncate">${prod.category}</p>
                            ${maxStock !== null ? `<span class="text-[10px] font-bold text-gray-400 shrink-0">${maxStock} left</span>` : ''}
                        </div>
                        <h3 class="font-bold text-xs sm:text-sm text-gray-800 mb-1 truncate">${prod.name}</h3>

                        ${prod.oldPrice
                            ? `<div class="flex items-center gap-2 mb-2">
                                   <span class="font-black text-gray-900 text-sm">$${prod.price.toFixed(2)}</span>
                                   <span class="text-[10px] text-gray-400 line-through">$${prod.oldPrice.toFixed(2)}</span>
                               </div>`
                            : `<p class="font-black text-gray-900 text-sm mb-2">$${prod.price.toFixed(2)}</p>`
                        }

                        ${renderSwatchesHtml(prod.uid)}
                        ${renderSizesHtml(prod.uid)}

                        <div class="flex items-center gap-0.5 text-[11px] mb-3">
                            ${renderStarsHtml(prod.uid, currentRating)}
                            <span class="text-gray-500 font-bold ml-1 text-[10px]">(${displayReviews})</span>
                        </div>
                    </div>

                    ${outOfStock
                        ? `<button type="button" disabled class="${btnClass}">
                               <i class="fa-solid fa-ban"></i>
                               <span>Out of Stock</span>
                           </button>`
                        : `<button type="button" class="${btnClass}" data-uid="${prod.uid}">
                               <i class="fa-solid fa-cart-shopping"></i>
                               <span>Add to Cart</span>
                           </button>`
                    }
                </div>
            `;
        }

        function renderSummerProducts() {
            const grid = document.getElementById('summerProductsGrid');
            const summary = document.getElementById('activeFilterSummary');
            if (!grid) return;

            const normalized = registerProducts(summerProductsList, 'summer');
            const q = searchQuery.trim().toLowerCase();
            const filtered = q
                ? normalized.filter((p) => {
                    const statusText = isProductOutOfStock(p) ? 'out of stock' : 'in stock';
                    return `${p.name} ${p.category} ${p.badge} ${statusText}`.toLowerCase().includes(q);
                })
                : normalized;

            if (summary) {
                summary.textContent = q
                    ? `Showing ${filtered.length} item(s) for "${searchQuery.trim()}"`
                    : `Showing ${filtered.length} summer item(s)`;
            }

            if (!filtered.length) {
                grid.innerHTML = `
                    <div class="col-span-full bg-white rounded-3xl p-8 text-center text-sm text-gray-600 shadow-sm space-y-3">
                        <p>No summer items found matching your search.</p>
                        <button id="resetSearchGridBtn" type="button" class="px-4 py-2 rounded-full bg-brand-dark text-white text-xs font-bold hover:bg-orange-500 transition">
                            Reset Search
                        </button>
                    </div>
                `;
                document.getElementById('resetSearchGridBtn')?.addEventListener('click', () => {
                    searchQuery = '';
                    const input = document.getElementById('searchInput');
                    if (input) input.value = '';
                    syncSearchClearButton();
                    renderSummerProducts();
                });
                return;
            }

            grid.innerHTML = filtered.map((p) => renderProductCard(p)).join('');
        }

        function syncSearchClearButton() {
            const clearBtn = document.getElementById('clearSearchBtn');
            if (!clearBtn) return;
            clearBtn.classList.toggle('hidden', searchQuery.trim().length === 0);
        }

        function setFlowStep(step) {
            if (!IS_LOGGED_IN) {
                requireAuthForPurchase('access cart and checkout');
                return;
            }

            currentFlowStep = step;
            const panels = {
                cart: document.getElementById('stepPanelCart'),
                checkout: document.getElementById('stepPanelCheckout'),
                confirm: document.getElementById('stepPanelConfirm'),
                history: document.getElementById('stepPanelHistory'),
            };
            Object.entries(panels).forEach(([key, el]) => {
                if (!el) return;
                el.classList.toggle('hidden', key !== step);
            });
            document.querySelectorAll('.flow-step-btn').forEach((btn) => {
                const s = btn.getAttribute('data-step');
                if (s === 'history') {
                    btn.classList.toggle('ring-2', s === step);
                    btn.classList.toggle('ring-[#B45309]', s === step);
                    return;
                }
                const active = s === step;
                btn.classList.toggle('bg-[#0284C7]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('shadow-xs', active);
                btn.classList.toggle('bg-gray-100', !active);
                btn.classList.toggle('text-gray-600', !active);
            });
            if (step === 'cart') renderCartView();
            if (step === 'checkout') renderCheckoutView();
            if (step === 'confirm') renderOrderConfirmationView();
            if (step === 'history') renderOrderHistoryView();
        }

        function openCheckoutFlow(step = 'cart') {
            if (!IS_LOGGED_IN) {
                requireAuthForPurchase('view cart or make a purchase');
                return;
            }

            const modal = document.getElementById('checkoutFlowModal');
            modal?.classList.remove('hidden');
            modal?.classList.add('flex');
            setFlowStep(step);
        }

        function closeCheckoutFlow() {
            const modal = document.getElementById('checkoutFlowModal');
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        }

        function updateCartBadges() {
            const countEl = document.getElementById('cartCount');
            const totalQty = IS_LOGGED_IN ? cart.reduce((sum, item) => sum + (Number(item.qty) || 1), 0) : 0;
            if (countEl) countEl.textContent = String(totalQty);
        }

        function getCartTotals() {
            const rawSubtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
            const discountAmount = rawSubtotal * promoDiscountRate;
            const grandTotal = Math.max(0, rawSubtotal - discountAmount);
            return { rawSubtotal, discountAmount, grandTotal };
        }

        function renderCartView() {
            const container = document.getElementById('cartItemsContainer');
            const rawSubEl = document.getElementById('cartRawSubtotal');
            const discRowEl = document.getElementById('cartDiscountRow');
            const discAmtEl = document.getElementById('cartDiscountAmount');
            const grandEl = document.getElementById('cartGrandTotal');
            updateCartBadges();
            if (!container || !rawSubEl || !grandEl) return;

            if (!cart.length) {
                container.innerHTML = `<div class="bg-white rounded-3xl p-10 text-center border border-gray-100 shadow-xs space-y-2"><i class="fa-solid fa-bag-shopping text-3xl text-gray-300"></i><p class="font-bold text-gray-800 text-sm">Your shopping cart is empty</p><p class="text-xs text-gray-500">Add items from Trending Summer Items to proceed.</p></div>`;
                rawSubEl.textContent = '$0.00';
                grandEl.textContent = '$0.00';
                discRowEl?.classList.add('hidden');
                discRowEl?.classList.remove('flex');
                return;
            }

            container.innerHTML = cart.map((item, idx) => {
                const colorHex = item.color || '#FACC15';
                const colorName = colorNameFromHex(colorHex);
                const itemSize = getSelectedSizeValue(item.size);
                const maxStock = getMaxStockForProduct(item.uid);
                const totalForProduct = getTotalCartQtyForProductId(item.id ?? item.uid);
                const atMaxStock = maxStock !== null && Number.isFinite(maxStock) && totalForProduct >= maxStock;

                const sizeSelectHtml = SIZE_OPTIONS.map((sz) =>
                    `<option value="${sz}" ${sz === itemSize ? 'selected' : ''}>${sz}</option>`
                ).join('');

                return `
                    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-gray-100 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <img src="${item.image}" alt="${item.name}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-contain bg-gray-50 p-1 border border-gray-100 shrink-0">
                            <div class="min-w-0">
                                <h4 class="font-extrabold text-sm sm:text-base text-gray-900 truncate">${item.name}</h4>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500 mt-1">
                                    <span>Color: <strong class="text-gray-700">${colorName}</strong></span>
                                    <span>•</span>
                                    <label class="inline-flex items-center gap-1">
                                        <span>Size:</span>
                                        <select data-cart-idx="${idx}" class="cart-size-select border border-gray-200 rounded-lg px-1.5 py-0.5 text-[11px] font-bold text-gray-800 bg-gray-50 outline-none focus:border-[#0284C7]">
                                            ${sizeSelectHtml}
                                        </select>
                                    </label>
                                    <span>• Unit: $${item.price.toFixed(2)}</span>
                                </div>
                                ${maxStock !== null ? `<p class="text-[11px] font-semibold ${atMaxStock ? 'text-amber-600' : 'text-gray-400'} mt-0.5">Available stock: ${maxStock} (In cart: ${totalForProduct})</p>` : ''}
                                <p class="font-black text-base text-[#0284C7] mt-1">$${(item.price * item.qty).toFixed(2)}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-end gap-2.5 shrink-0">
                            <div class="inline-flex items-center border border-gray-200 rounded-xl bg-white overflow-hidden">
                                <button type="button" class="cart-qty-btn w-8 h-8 hover:bg-gray-100 text-gray-700 text-xs font-bold flex items-center justify-center" data-cart-idx="${idx}" data-delta="-1" aria-label="Decrease quantity">-</button>
                                <span class="w-8 text-center text-xs font-extrabold text-gray-900">${item.qty}</span>
                                <button type="button" class="cart-qty-btn w-8 h-8 ${atMaxStock ? 'opacity-40 cursor-not-allowed bg-gray-50' : 'hover:bg-gray-100'} text-gray-700 text-xs font-bold flex items-center justify-center" ${atMaxStock ? 'disabled' : ''} data-cart-idx="${idx}" data-delta="1" aria-label="Increase quantity">+</button>
                            </div>
                            <button type="button" class="cart-remove-btn w-9 h-9 rounded-xl bg-red-50 hover:bg-red-100 text-red-500 flex items-center justify-center transition" data-cart-idx="${idx}" aria-label="Remove item">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');

            const { rawSubtotal, discountAmount, grandTotal } = getCartTotals();
            rawSubEl.textContent = `$${rawSubtotal.toFixed(2)}`;
            grandEl.textContent = `$${grandTotal.toFixed(2)}`;
            if (discountAmount > 0 && discRowEl && discAmtEl) {
                discRowEl.classList.remove('hidden');
                discRowEl.classList.add('flex');
                discAmtEl.textContent = `-$${discountAmount.toFixed(2)}`;
            } else {
                discRowEl?.classList.add('hidden');
                discRowEl?.classList.remove('flex');
            }
        }

        function renderCheckoutView() {
            const summaryItems = document.getElementById('checkoutSummaryItems');
            const totalDisp = document.getElementById('checkoutTotalDisplay');
            if (!summaryItems || !totalDisp) return;
            if (!cart.length) {
                summaryItems.innerHTML = `<p class="text-gray-400">No items in cart.</p>`;
                totalDisp.textContent = '$0.00';
                return;
            }
            summaryItems.innerHTML = cart.map((item) => {
                const sz = getSelectedSizeValue(item.size);
                return `<div class="flex items-center justify-between text-gray-700 py-1 border-b border-gray-50"><span class="truncate pr-2">${item.name} <span class="text-gray-400 font-semibold">[${sz}]</span> <strong class="text-gray-900">x${item.qty}</strong></span><span class="font-bold text-gray-900 shrink-0">$${(item.price * item.qty).toFixed(2)}</span></div>`;
            }).join('');
            const { grandTotal } = getCartTotals();
            totalDisp.textContent = `$${grandTotal.toFixed(2)}`;
        }

        function addToCart(uid) {
            if (!IS_LOGGED_IN) {
                requireAuthForPurchase('add items to cart');
                return;
            }

            const prod = productsMap.get(uid);
            if (!prod) return;
            if (isProductOutOfStock(prod)) {
                showToast(`"${prod.name}" is Out of Stock`);
                renderSummerProducts();
                return;
            }

            const maxStock = getMaxStockForProduct(prod);
            const currentTotal = getTotalCartQtyForProductId(prod.id);
            if (maxStock !== null && Number.isFinite(maxStock) && currentTotal >= maxStock) {
                showToast(`Only ${maxStock} in stock for "${prod.name}"`);
                return;
            }

            const color = getSelectedColor(uid);
            const size = getSelectedSize(uid);
            const existing = cart.find((c) => c.uid === uid && (c.color || '#FACC15') === color && getSelectedSizeValue(c.size) === size);
            if (existing) existing.qty += 1;
            else cart.push({ uid: prod.uid, id: prod.id, name: prod.name, price: prod.price, image: prod.image, color, size, qty: 1 });
            saveJson(STORAGE_KEYS.cart, cart);
            updateCartBadges();
            showToast(`Added "${prod.name}" (${size}) to cart`);
        }

        function formatOrderCode(index) {
            return `#INV-2026-${String(index + 1).padStart(4, '0')}`;
        }

        function getTodayDateKey() {
            const now = new Date();
            const y = now.getFullYear();
            const m = String(now.getMonth() + 1).padStart(2, '0');
            const d = String(now.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function normalizeDateKey(rawDate) {
            const str = String(rawDate || '').trim();
            const match = str.match(/\d{4}-\d{2}-\d{2}/);
            return match ? match[0] : (str || getTodayDateKey());
        }

        function buildCustomerKey(name, phone) {
            const cleanName = String(name || '').trim().toLowerCase().replace(/\s+/g, ' ');
            const cleanPhone = String(phone || '').trim().replace(/[^0-9+]/g, '');
            return `${cleanName}__${cleanPhone}`;
        }

        function parseSummaryToItems(ord) {
            if (Array.isArray(ord.purchasedItems) && ord.purchasedItems.length > 0) {
                return ord.purchasedItems.map((it) => ({
                    uid: it.uid || '',
                    id: it.id || null,
                    name: it.name || 'Product',
                    price: Number(it.price) || 0,
                    image: it.image || ord.firstImage || 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120',
                    size: getSelectedSizeValue(it.size),
                    qty: Math.max(1, Number(it.qty) || 1),
                }));
            }

            const rawSummary = String(ord.itemsSummary || '').trim();
            if (!rawSummary) {
                const count = Math.max(1, Number(ord.itemsCount) || 1);
                return [{
                    name: 'Purchased Product',
                    price: Number(ord.total || 0) / count,
                    image: ord.firstImage || 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120',
                    size: 'M',
                    qty: count,
                }];
            }

            const parts = rawSummary.split(',').map((s) => s.trim()).filter(Boolean);
            const parsed = parts.map((part) => {
                const sizeMatch = part.match(/\[([SMLX]+)\]/i);
                const qtyMatch = part.match(/\(x(\d+)\)/i);
                const size = sizeMatch ? getSelectedSizeValue(sizeMatch[1]) : 'M';
                const qty = qtyMatch ? Math.max(1, Number(qtyMatch[1])) : 1;
                const cleanName = part
                    .replace(/\[[^\]]+\]/g, '')
                    .replace(/\(x\d+\)/gi, '')
                    .trim() || 'Product';

                return {
                    name: cleanName,
                    price: 0,
                    image: ord.firstImage || 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120',
                    size,
                    qty,
                };
            });

            const totalQty = parsed.reduce((s, x) => s + x.qty, 0) || 1;
            const totalAmt = Number(ord.total || 0);
            const hasPrices = parsed.some((x) => x.price > 0);
            if (!hasPrices && totalAmt > 0) {
                const fallbackUnit = totalAmt / totalQty;
                parsed.forEach((x) => {
                    x.price = Number(fallbackUnit.toFixed(2));
                });
            }
            return parsed;
        }

        function getGroupedDailyOrders() {
            const groupsMap = new Map();
            const paidOrders = orders.filter((rawOrd) => Boolean(rawOrd && rawOrd.isPaid === true));

            paidOrders.forEach((rawOrd, idx) => {
                const dateKey = normalizeDateKey(rawOrd.date);
                const custKey = rawOrd.customerKey || buildCustomerKey(rawOrd.customerName, rawOrd.customerPhone);
                const groupKey = `${dateKey}__${custKey}`;
                const items = parseSummaryToItems(rawOrd);
                const ordTotal = Number(rawOrd.total || 0);
                const ordQty = items.reduce((s, it) => s + (Number(it.qty) || 1), 0);

                if (!groupsMap.has(groupKey)) {
                    groupsMap.set(groupKey, {
                        groupKey,
                        code: rawOrd.code || formatOrderCode(idx),
                        date: dateKey,
                        time: rawOrd.time || '',
                        customerKey: custKey,
                        customerName: rawOrd.customerName || 'Customer',
                        customerPhone: rawOrd.customerPhone || '',
                        customerAddress: rawOrd.customerAddress || '',
                        purchasedItems: [...items],
                        itemsCount: ordQty,
                        total: Number(ordTotal.toFixed(2)),
                        mergedCount: 1,
                        isPaid: true,
                        paymentMethod: rawOrd.paymentMethod || 'Paid',
                    });
                } else {
                    const g = groupsMap.get(groupKey);
                    g.purchasedItems.push(...items);
                    g.itemsCount += ordQty;
                    g.total = Number((g.total + ordTotal).toFixed(2));
                    g.mergedCount += 1;
                    if (rawOrd.time) g.time = rawOrd.time;
                    if (rawOrd.customerAddress) g.customerAddress = rawOrd.customerAddress;
                    if (rawOrd.paymentMethod) g.paymentMethod = rawOrd.paymentMethod;
                }
            });

            return [...groupsMap.values()].map((g) => {
                g.firstImage = g.purchasedItems[0]?.image || 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120';
                g.itemsSummary = g.purchasedItems
                    .map((it) => `${it.name} [${getSelectedSizeValue(it.size)}] (x${it.qty})`)
                    .join(', ');
                return g;
            });
        }

        function updateOrdersBadge() {
            const el = document.getElementById('flowHistoryCount');
            const heroEl = document.getElementById('heroHistoryCount');
            const grouped = getGroupedDailyOrders();
            if (el) el.textContent = String(grouped.length);
            if (heroEl) heroEl.textContent = String(grouped.length);
        }

        function recalculateInvoiceFromItems(ord) {
            if (!ord) return ord;
            const list = Array.isArray(ord.purchasedItems) ? ord.purchasedItems : [];
            const totalQty = list.reduce((sum, it) => sum + (Number(it.qty) || 1), 0);
            const totalPrice = list.reduce((sum, it) => sum + ((Number(it.price) || 0) * (Number(it.qty) || 1)), 0);
            ord.itemsCount = totalQty;
            ord.total = Number(totalPrice.toFixed(2));
            ord.firstImage = list[0]?.image || 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120';
            ord.itemsSummary = list.map((it) => `${it.name} [${getSelectedSizeValue(it.size)}] (x${it.qty})`).join(', ');
            return ord;
        }

        function commitPaidOrderToHistory(ordObj, paymentMethodLabel = 'Paid') {
            if (!ordObj) return;

            const todayDate = normalizeDateKey(ordObj.date || getTodayDateKey());
            const customerKey = ordObj.customerKey || buildCustomerKey(ordObj.customerName, ordObj.customerPhone);
            const itemsToAdd = parseSummaryToItems(ordObj);
            if (!itemsToAdd.length) return;

            const existingCustomerSameDayIdx = orders.findIndex((o) => {
                if (!o || o.isPaid !== true) return false;
                const oKey = o.customerKey || buildCustomerKey(o.customerName, o.customerPhone);
                return normalizeDateKey(o.date) === todayDate && oKey === customerKey;
            });

            let committedInvoice;
            if (existingCustomerSameDayIdx >= 0) {
                const existing = orders[existingCustomerSameDayIdx];
                const existingItems = parseSummaryToItems(existing);
                existing.purchasedItems = [...existingItems, ...itemsToAdd];
                existing.customerKey = customerKey;
                existing.customerName = ordObj.customerName;
                existing.customerPhone = ordObj.customerPhone;
                existing.customerAddress = ordObj.customerAddress;
                existing.date = todayDate;
                existing.time = ordObj.time || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                existing.mergedCount = (Number(existing.mergedCount) || 1) + 1;
                existing.isPaid = true;
                existing.paymentMethod = paymentMethodLabel;
                recalculateInvoiceFromItems(existing);
                orders[existingCustomerSameDayIdx] = existing;
                committedInvoice = existing;
            } else {
                const code = ordObj.code || formatOrderCode(orders.length);
                committedInvoice = {
                    code,
                    customerKey,
                    customerName: ordObj.customerName,
                    customerPhone: ordObj.customerPhone,
                    customerAddress: ordObj.customerAddress,
                    purchasedItems: itemsToAdd,
                    itemsCount: ordObj.itemsCount,
                    itemsSummary: ordObj.itemsSummary,
                    firstImage: ordObj.firstImage,
                    total: Number(ordObj.total || 0),
                    date: todayDate,
                    time: ordObj.time || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                    mergedCount: 1,
                    isPaid: true,
                    paymentMethod: paymentMethodLabel,
                };
                recalculateInvoiceFromItems(committedInvoice);
                orders.push(committedInvoice);
            }

            orders = orders.filter((o) => Boolean(o && o.isPaid === true));
            saveJson(STORAGE_KEYS.orders, orders);
            pendingPaymentOrder = null;
            lastConfirmedOrder = committedInvoice;
            updateOrdersBadge();
            renderOrderHistoryView();
        }

        function removeItemFromGroupedHistory(groupKey, itemIndex) {
            const grouped = getGroupedDailyOrders();
            const targetGroup = grouped.find((g) => g.groupKey === groupKey);
            if (!targetGroup || !Array.isArray(targetGroup.purchasedItems)) return;

            const removedItem = targetGroup.purchasedItems[itemIndex];
            if (!removedItem) return;

            targetGroup.purchasedItems.splice(itemIndex, 1);

            const remainingOrders = orders.filter((rawOrd) => {
                if (!rawOrd || rawOrd.isPaid !== true) return false;
                const dKey = normalizeDateKey(rawOrd.date);
                const cKey = rawOrd.customerKey || buildCustomerKey(rawOrd.customerName, rawOrd.customerPhone);
                return `${dKey}__${cKey}` !== groupKey;
            });

            if (targetGroup.purchasedItems.length > 0) {
                recalculateInvoiceFromItems(targetGroup);
                remainingOrders.push(targetGroup);
            }

            orders = remainingOrders;
            saveJson(STORAGE_KEYS.orders, orders);

            if (lastConfirmedOrder && buildCustomerKey(lastConfirmedOrder.customerName, lastConfirmedOrder.customerPhone) === targetGroup.customerKey && normalizeDateKey(lastConfirmedOrder.date) === targetGroup.date) {
                lastConfirmedOrder = targetGroup.purchasedItems.length > 0 ? targetGroup : null;
            }

            updateOrdersBadge();
            renderOrderHistoryView();
            renderOrderConfirmationView();
            showToast(`Removed "${removedItem.name}" from invoice`);
        }

        function removePurchasedItemFromInvoice(orderCode, itemIndex) {
            const activeTarget = pendingPaymentOrder && pendingPaymentOrder.code === orderCode
                ? pendingPaymentOrder
                : (lastConfirmedOrder && lastConfirmedOrder.code === orderCode ? lastConfirmedOrder : null);

            if (!activeTarget || !Array.isArray(activeTarget.purchasedItems) || !activeTarget.purchasedItems[itemIndex]) return;

            const removedItem = activeTarget.purchasedItems[itemIndex];
            activeTarget.purchasedItems.splice(itemIndex, 1);

            if (activeTarget.purchasedItems.length === 0) {
                if (pendingPaymentOrder && pendingPaymentOrder.code === orderCode) {
                    pendingPaymentOrder = null;
                }
                if (lastConfirmedOrder && lastConfirmedOrder.code === orderCode) {
                    lastConfirmedOrder = null;
                }
                orders = orders.filter((o) => o.code !== orderCode);
                saveJson(STORAGE_KEYS.orders, orders);
            } else {
                recalculateInvoiceFromItems(activeTarget);
                if (activeTarget.isPaid === true) {
                    const idxInOrders = orders.findIndex((o) => o.code === orderCode);
                    if (idxInOrders >= 0) {
                        orders[idxInOrders] = activeTarget;
                        saveJson(STORAGE_KEYS.orders, orders);
                    }
                }
            }

            updateOrdersBadge();
            renderOrderConfirmationView();
            renderOrderHistoryView();
            showToast(`Removed "${removedItem.name}" from invoice`);
        }

        function parsePaidAmountAgainstQr(rawInput, expectedUsd, expectedKhr) {
            const cleaned = String(rawInput || '').trim();
            if (!cleaned) return { matches: false, reason: 'missing_amount' };

            const hasKhrKeyword = /\b(khr|riel|៛)\b/i.test(cleaned);
            const hasUsdSymbol = /\$|\busd\b/i.test(cleaned);

            const numMatch = cleaned.match(/(\d+(?:[.,]\d{1,2})?)/);
            if (!numMatch) return { matches: false, reason: 'invalid_number' };

            const rawNumber = Number(numMatch[1].replace(/,/g, ''));
            if (!Number.isFinite(rawNumber) || rawNumber <= 0) {
                return { matches: false, reason: 'invalid_number' };
            }

            if (hasKhrKeyword || (!hasUsdSymbol && rawNumber > expectedUsd * 10)) {
                return {
                    matches: Math.abs(rawNumber - expectedKhr) <= 50,
                    currency: 'KHR',
                    entered: rawNumber,
                    expected: expectedKhr,
                };
            }

            return {
                matches: Math.abs(rawNumber - expectedUsd) <= 0.01,
                currency: 'USD',
                entered: rawNumber,
                expected: expectedUsd,
            };
        }

        function renderOrderConfirmationView() {
            const box = document.getElementById('orderConfirmContent');
            if (!box) return;
            const activeOrder = pendingPaymentOrder || lastConfirmedOrder;
            if (!activeOrder) {
                box.innerHTML = `<div class="bg-white rounded-3xl p-8 text-center border border-gray-100"><p class="text-xs text-gray-500 py-6">No active invoice items remaining or no order confirmed yet.</p></div>`;
                return;
            }

            const ord = recalculateInvoiceFromItems(activeOrder);
            const isPaidOrder = Boolean(ord.isPaid === true);
            const itemsList = Array.isArray(ord.purchasedItems) ? ord.purchasedItems : [];
            const usdTotal = Number(ord.total || 0);
            const khrTotal = Math.round(usdTotal * KHR_RATE);
            const formattedUsd = '$' + usdTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const formattedKhr = '≈ ' + khrTotal.toLocaleString('en-US') + ' KHR (៛)';
            const orderTime = ord.time || new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const groupedCount = getGroupedDailyOrders().length;

            const purchasedItemsHtml = itemsList.map((it, idx) => {
                const unitPrice = Number(it.price || 0);
                const qty = Number(it.qty || 1);
                const lineTotal = unitPrice * qty;
                const sz = getSelectedSizeValue(it.size);
                const imgSrc = it.image || 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120';
                return `
                    <div class="flex items-center justify-between gap-3 py-2.5 border-b border-slate-100 last:border-b-0">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="${imgSrc}" alt="${it.name}" class="w-11 h-11 rounded-xl object-contain bg-slate-50 p-0.5 border border-slate-200 shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-slate-900 truncate">${it.name}</p>
                                <p class="text-[10px] text-slate-400 font-semibold mt-0.5">
                                    Size: <strong class="text-slate-700">${sz}</strong> • Qty: <strong class="text-slate-700">x${qty}</strong> • $${unitPrice.toFixed(2)} ea
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="text-xs font-extrabold text-slate-900">$${lineTotal.toFixed(2)}</span>
                            <button type="button"
                                class="invoice-remove-item-btn no-print px-2 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[10px] font-bold inline-flex items-center gap-1 transition"
                                data-order-code="${ord.code}"
                                data-item-idx="${idx}"
                                title="Cancel / Remove this item">
                                <i class="fa-solid fa-trash-can text-[10px]"></i>
                                <span>Remove</span>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');

            box.innerHTML = `
                <div class="${isPaidOrder ? 'bg-[#F2FBF7] border-[#34D399]' : 'bg-amber-50/70 border-amber-400'} border-2 rounded-2xl p-5 sm:p-6 text-center shadow-xs">
                    <div class="w-12 h-12 rounded-full ${isPaidOrder ? 'bg-[#D1FAE5] text-[#059669]' : 'bg-amber-100 text-amber-600'} flex items-center justify-center mx-auto mb-3 text-xl">
                        <i class="fa-solid ${isPaidOrder ? 'fa-check' : 'fa-clock'}"></i>
                    </div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">${isPaidOrder ? 'Payment Completed — Added to Order History!' : 'Complete Payment to Save to Order History'}</h2>
                    <div class="flex flex-wrap items-center justify-center gap-2 mt-2.5 text-xs">
                        <span class="text-slate-500 font-medium">Invoice ID:</span>
                        <span id="confOrderCodeText" class="bg-white border border-slate-200 px-3 py-1 rounded-lg font-extrabold text-slate-900">${ord.code}</span>
                        <button type="button" id="copyConfOrderCodeBtn" class="no-print bg-white hover:bg-slate-50 border border-slate-200 px-2.5 py-1 rounded-lg font-bold text-slate-600 inline-flex items-center gap-1 transition">
                            <i class="fa-regular fa-copy text-[11px]"></i>
                            <span id="copyConfCodeLabel">Copy</span>
                        </button>
                    </div>
                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 bg-white border ${isPaidOrder ? 'border-[#A7F3D0] text-[#059669]' : 'border-amber-200 text-amber-700'} px-4 py-1 rounded-full text-xs font-bold shadow-2xs">
                            <span class="w-2 h-2 rounded-full ${isPaidOrder ? 'bg-[#10B981]' : 'bg-amber-500 animate-pulse'}"></span>
                            <span>${isPaidOrder ? `Status: ${ord.paymentMethod || 'Processing (Paid)'}` : 'Status: Processing (Awaiting Payment — Not in History)'}</span>
                        </span>
                    </div>
                </div>

                <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:px-8 sm:py-5 shadow-2xs">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 items-center">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-[#10B981] text-white flex items-center justify-center text-xs shrink-0 shadow-xs">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div class="leading-tight">
                                <p class="text-xs font-extrabold text-slate-900">Order Placed</p>
                                <p class="text-[10px] text-slate-400 font-semibold">${orderTime}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full ${isPaidOrder ? 'bg-[#10B981]' : 'bg-amber-500'} text-white flex items-center justify-center text-xs font-extrabold shrink-0 shadow-xs">
                                ${isPaidOrder ? '<i class="fa-solid fa-check"></i>' : '2'}
                            </div>
                            <div class="leading-tight">
                                <p class="text-xs font-extrabold text-slate-900">Payment</p>
                                <p class="text-[10px] ${isPaidOrder ? 'text-emerald-600' : 'text-amber-600'} font-semibold">${isPaidOrder ? 'Completed' : 'Pending'}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full ${isPaidOrder ? 'bg-[#1E3A2F]' : 'bg-slate-100 border border-slate-300 text-slate-500'} text-white flex items-center justify-center text-xs font-extrabold shrink-0 shadow-xs">3</div>
                            <div class="leading-tight">
                                <p class="text-xs font-extrabold text-slate-900">Preparing</p>
                                <p class="text-[10px] text-slate-400 font-semibold">Packing items</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-300 text-slate-500 flex items-center justify-center text-xs font-extrabold shrink-0">4</div>
                            <div class="leading-tight">
                                <p class="text-xs font-bold text-slate-500">Out for Delivery</p>
                                <p class="text-[10px] text-slate-400 font-semibold">Est. 2 - 4 hours</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    <div class="lg:col-span-6 space-y-4">
                        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs space-y-3">
                            <div class="flex items-center gap-2 border-b border-slate-100 pb-2.5">
                                <span class="text-rose-500"><i class="fa-solid fa-location-dot"></i></span>
                                <h3 class="text-sm font-extrabold text-slate-900">Delivery Address</h3>
                            </div>
                            <div class="grid grid-cols-3 gap-y-2 text-xs">
                                <span class="text-slate-400 font-medium">Customer:</span>
                                <span class="col-span-2 font-extrabold text-slate-900">${ord.customerName}</span>
                                <span class="text-slate-400 font-medium">Phone:</span>
                                <span class="col-span-2 font-extrabold text-[#1E3A2F]">${ord.customerPhone}</span>
                                <span class="text-slate-400 font-medium">Address:</span>
                                <span class="col-span-2 font-bold text-slate-800 leading-relaxed">${ord.customerAddress}</span>
                            </div>
                        </div>

                        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs space-y-3.5">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="text-amber-600"><i class="fa-solid fa-box"></i></span>
                                    <h3 class="text-sm font-extrabold text-slate-900">Purchased Items (Single Invoice)</h3>
                                </div>
                                <span class="bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0] text-[10px] font-extrabold px-2.5 py-0.5 rounded-full">${ord.itemsCount} Item(s)</span>
                            </div>
                            <div class="max-h-60 overflow-y-auto pr-1 divide-y divide-slate-100">
                                ${purchasedItemsHtml}
                            </div>
                            <div class="border-t border-slate-100 pt-3 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-slate-500 font-semibold">Total Amount:</span>
                                    <span class="text-base font-extrabold text-slate-900">${formattedUsd}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-slate-500 font-semibold">Payment Method:</span>
                                    <span id="selectedGatewayLabel" class="bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0] text-[10px] font-extrabold px-2.5 py-1 rounded-md">KHQR</span>
                                </div>
                            </div>
                        </div>

                        <div class="no-print bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs space-y-2.5">
                            <p class="text-[11px] font-extrabold text-slate-700 uppercase tracking-wider">Select Payment Gateway</p>
                            <div class="grid grid-cols-3 gap-2">
                                <button type="button" data-gw="khqr" class="gw-select-btn border-2 border-rose-500 bg-rose-50/40 rounded-xl p-2.5 text-left transition">
                                    <div class="flex items-center justify-between">
                                        <span class="font-black text-[11px] text-rose-600">KHQR</span>
                                        <i class="fa-solid fa-qrcode text-rose-500 text-xs"></i>
                                    </div>
                                    <p class="text-[9px] text-slate-500 mt-0.5">Bakong / Wing</p>
                                </button>
                                <button type="button" data-gw="card" class="gw-select-btn border border-slate-200 hover:border-slate-300 rounded-xl p-2.5 text-left transition">
                                    <div class="flex items-center justify-between">
                                        <span class="font-extrabold text-[11px] text-slate-800">Card</span>
                                        <i class="fa-regular fa-credit-card text-indigo-600 text-xs"></i>
                                    </div>
                                    <p class="text-[9px] text-slate-500 mt-0.5">Visa / Master</p>
                                </button>
                                <button type="button" data-gw="cod" class="gw-select-btn border border-slate-200 hover:border-slate-300 rounded-xl p-2.5 text-left transition">
                                    <div class="flex items-center justify-between">
                                        <span class="font-extrabold text-[11px] text-slate-800">COD</span>
                                        <i class="fa-solid fa-truck text-emerald-600 text-xs"></i>
                                    </div>
                                    <p class="text-[9px] text-slate-500 mt-0.5">Cash on Delivery</p>
                                </button>
                            </div>
                        </div>

                        <div class="no-print grid grid-cols-3 gap-2">
                            <button type="button" id="continueShopFromConfBtn" class="bg-white hover:bg-slate-50 border border-slate-200 rounded-xl py-2 px-2 text-[11px] font-bold text-slate-700 flex items-center justify-center gap-1 transition">
                                <i class="fa-solid fa-sun text-amber-500"></i>
                                <span>Summer Drop</span>
                            </button>
                            <button type="button" id="goToHistoryFromConfBtn" class="bg-white hover:bg-slate-50 border border-slate-200 rounded-xl py-2 px-2 text-[11px] font-bold text-slate-700 flex items-center justify-center gap-1 transition">
                                <i class="fa-solid fa-clock-rotate-left text-slate-500"></i>
                                <span>History (${groupedCount})</span>
                            </button>
                            <button type="button" onclick="window.print()" class="bg-white hover:bg-slate-50 border border-slate-200 rounded-xl py-2 px-2 text-[11px] font-bold text-slate-700 flex items-center justify-center gap-1 transition">
                                <i class="fa-solid fa-print text-slate-500"></i>
                                <span>Print Invoice</span>
                            </button>
                        </div>
                    </div>

                    <div class="lg:col-span-6 space-y-4">
                        <div id="gwPanelKhqr" class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
                            <div class="bg-[#E11D48] px-4 py-2.5 flex items-center justify-between text-white">
                                <div class="flex items-center gap-2">
                                    <span class="font-black text-sm tracking-tight">KHQR</span>
                                    <span class="text-[10px] text-rose-100 font-medium">Bakong Accepted</span>
                                </div>
                                <span class="bg-white text-[#E11D48] font-black text-[10px] px-2 py-0.5 rounded">KHQR</span>
                            </div>

                            <div class="p-4 text-center space-y-3">
                                <div class="inline-flex items-center gap-1.5 bg-rose-50 border border-rose-200 text-rose-600 text-[10px] font-bold px-3 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                    <span>QR Expires In: <span id="confQrTimer">15:00</span></span>
                                </div>

                                <div>
                                    <p class="text-[11px] text-slate-400 font-semibold">Required QR Amount</p>
                                    <h3 class="text-2xl font-extrabold text-slate-900 mt-0.5">${formattedUsd}</h3>
                                    <p class="text-xs font-extrabold text-[#059669]">${formattedKhr}</p>
                                </div>

                                <div class="w-44 h-56 mx-auto border-2 border-slate-800 rounded-2xl p-1.5 bg-white flex items-center justify-center relative shadow-xs overflow-hidden">
                                    <img src="${KHQR_IMAGE_URL}" alt="KHQR - POV RATHA" class="w-full h-full object-contain rounded-xl">
                                </div>

                                <div class="bg-slate-50 border border-slate-100 rounded-xl p-3 text-left text-[11px] space-y-1.5">
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Payment:</span>
                                        <span class="font-extrabold text-slate-800">KHQR (Bakong)</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Account Name:</span>
                                        <span class="font-extrabold text-slate-800">POV RATHA</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">QR Required Amount:</span>
                                        <span class="font-extrabold text-rose-600">${formattedUsd} (${khrTotal.toLocaleString('en-US')} KHR)</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="gwPanelCard" class="hidden bg-white border border-slate-200/80 rounded-2xl p-5 shadow-2xs space-y-3">
                            <h3 class="text-xs font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">Credit / Debit Card Payment</h3>
                            <form id="cardPayForm" class="space-y-3 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Cardholder Name</label>
                                    <input type="text" required placeholder="POV RATHA" class="w-full border border-slate-200 rounded-xl px-3 py-2 outline-none focus:border-indigo-500">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Card Number</label>
                                    <input type="text" required maxlength="19" placeholder="4532 •••• •••• 8899" class="w-full border border-slate-200 rounded-xl px-3 py-2 outline-none focus:border-indigo-500">
                                </div>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Expiry (MM/YY)</label>
                                        <input type="text" required maxlength="5" placeholder="08/28" class="w-full border border-slate-200 rounded-xl px-3 py-2 outline-none focus:border-indigo-500">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">CVV</label>
                                        <input type="password" required maxlength="3" placeholder="•••" class="w-full border border-slate-200 rounded-xl px-3 py-2 outline-none focus:border-indigo-500">
                                    </div>
                                </div>
                                <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs transition">
                                    Pay ${formattedUsd} Now
                                </button>
                            </form>
                        </div>

                        <div id="gwPanelCod" class="hidden bg-white border border-slate-200/80 rounded-2xl p-6 text-center shadow-2xs space-y-3">
                            <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-lg">
                                <i class="fa-solid fa-hand-holding-dollar"></i>
                            </div>
                            <h4 class="font-extrabold text-sm text-slate-900">Cash on Delivery (COD)</h4>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                Please prepare <strong class="text-slate-900">${formattedUsd}</strong> in cash to pay our delivery rider upon arrival.
                            </p>
                            <button type="button" id="confirmCodBtn" class="w-full py-2.5 rounded-xl bg-[#18382B] hover:bg-[#122b21] text-white font-extrabold text-xs transition">
                                Confirm Cash on Delivery
                            </button>
                        </div>

                        <div id="receiptUploadBox" class="no-print bg-white border border-slate-200/80 rounded-2xl p-4 shadow-2xs space-y-3">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                <div class="flex items-center gap-2">
                                    <span class="text-slate-600"><i class="fa-solid fa-receipt"></i></span>
                                    <h3 class="text-xs font-extrabold text-slate-900">Upload Payment Receipt</h3>
                                </div>
                                <span class="text-[10px] font-bold text-rose-600">Required: ${formattedUsd} / ${khrTotal.toLocaleString('en-US')} KHR</span>
                            </div>

                            <form id="submitReceiptForm" class="space-y-2.5" novalidate>
                                <label class="block border-2 border-dashed border-slate-300 hover:border-emerald-500 rounded-xl p-4 text-center cursor-pointer transition bg-slate-50/50">
                                    <input id="receiptImageInput" type="file" accept="image/*" class="hidden">
                                    <p id="receiptSelectedFile" class="text-[11px] font-extrabold text-slate-800">Click to upload receipt screenshot</p>
                                    <p class="text-[9px] text-slate-400 mt-0.5">Supports JPG, PNG, WEBP (Max 10MB)</p>
                                </label>

                                <div>
                                    <label for="receiptPaidAmountInput" class="block text-[10px] font-extrabold text-slate-700 mb-1">
                                        Paid Amount on Receipt (Must match QR: ${formattedUsd} or ${khrTotal.toLocaleString('en-US')} KHR) *
                                    </label>
                                    <input id="receiptPaidAmountInput" type="text" placeholder="e.g. ${usdTotal.toFixed(2)} or ${khrTotal} KHR"
                                        class="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none focus:border-emerald-600">
                                </div>

                                <input id="receiptTxRefInput" type="text" placeholder="Transaction ID / Reference (Optional)"
                                    class="w-full border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none focus:border-emerald-600">

                                <div id="receiptFeedbackAlert" class="hidden rounded-xl px-3 py-2 text-[11px] font-bold border"></div>

                                <button id="submitReceiptBtn" type="submit"
                                    class="w-full py-2.5 rounded-xl bg-[#18382B] hover:bg-[#122b21] text-white font-extrabold text-xs flex items-center justify-center gap-1.5 transition shadow-xs">
                                    <i class="fa-solid fa-check"></i>
                                    <span>Submit Payment Receipt</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            `;

            box.querySelectorAll('.invoice-remove-item-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const code = btn.getAttribute('data-order-code');
                    const idx = Number(btn.getAttribute('data-item-idx'));
                    if (code && Number.isInteger(idx)) {
                        removePurchasedItemFromInvoice(code, idx);
                    }
                });
            });

            document.getElementById('copyConfOrderCodeBtn')?.addEventListener('click', () => {
                navigator.clipboard?.writeText(ord.code);
                const lbl = document.getElementById('copyConfCodeLabel');
                if (lbl) {
                    lbl.textContent = 'Copied!';
                    setTimeout(() => lbl.textContent = 'Copy', 1500);
                }
            });

            document.getElementById('goToHistoryFromConfBtn')?.addEventListener('click', () => setFlowStep('history'));
            document.getElementById('continueShopFromConfBtn')?.addEventListener('click', closeCheckoutFlow);

            box.querySelectorAll('.gw-select-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const gw = btn.getAttribute('data-gw');
                    const panels = {
                        khqr: document.getElementById('gwPanelKhqr'),
                        card: document.getElementById('gwPanelCard'),
                        cod: document.getElementById('gwPanelCod'),
                    };
                    const labels = {
                        khqr: 'KHQR',
                        card: 'VISA / MASTERCARD',
                        cod: 'Cash on Delivery (COD)',
                    };

                    box.querySelectorAll('.gw-select-btn').forEach((b) => {
                        const active = b.getAttribute('data-gw') === gw;
                        b.className = active
                            ? 'gw-select-btn border-2 border-rose-500 bg-rose-50/40 rounded-xl p-2.5 text-left transition'
                            : 'gw-select-btn border border-slate-200 hover:border-slate-300 rounded-xl p-2.5 text-left transition';
                    });

                    Object.entries(panels).forEach(([k, el]) => {
                        el?.classList.toggle('hidden', k !== gw);
                    });

                    document.getElementById('receiptUploadBox')?.classList.toggle('hidden', gw !== 'khqr');
                    const lbl = document.getElementById('selectedGatewayLabel');
                    if (lbl) lbl.textContent = labels[gw] || 'KHQR';
                });
            });

            function showReceiptAlert(message, type = 'error') {
                const alertEl = document.getElementById('receiptFeedbackAlert');
                if (!alertEl) return;
                alertEl.classList.remove('hidden', 'bg-red-50', 'border-red-200', 'text-red-700', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-700');
                if (type === 'success') {
                    alertEl.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-700');
                } else {
                    alertEl.classList.add('bg-red-50', 'border-red-200', 'text-red-700');
                }
                alertEl.textContent = message;
            }

            const receiptFileInput = document.getElementById('receiptImageInput');
            const receiptFileLabel = document.getElementById('receiptSelectedFile');
            const receiptAmountInput = document.getElementById('receiptPaidAmountInput');
            const submitReceiptBtn = document.getElementById('submitReceiptBtn');

            function refreshReceiptSubmitState() {
                const hasFile = Boolean(receiptFileInput && receiptFileInput.files && receiptFileInput.files.length > 0);
                if (!submitReceiptBtn) return;
                submitReceiptBtn.classList.toggle('opacity-70', !hasFile);
            }

            receiptFileInput?.addEventListener('change', () => {
                const file = receiptFileInput.files && receiptFileInput.files[0];
                if (receiptFileLabel) {
                    receiptFileLabel.textContent = file ? file.name : 'Click to upload receipt screenshot';
                }
                if (file) {
                    showReceiptAlert('Receipt image attached. Enter the paid amount matching the QR code to submit.', 'success');
                } else {
                    showReceiptAlert('Please upload a payment receipt image first.', 'error');
                }
                refreshReceiptSubmitState();
            });

            refreshReceiptSubmitState();

            function markPaymentSuccess(statusText = 'Processing (Paid)') {
                commitPaidOrderToHistory(ord, statusText);
                renderOrderConfirmationView();
                showToast('Payment confirmed! Added to Order History.', false);
            }

            document.getElementById('submitReceiptForm')?.addEventListener('submit', (e) => {
                e.preventDefault();

                const file = receiptFileInput && receiptFileInput.files && receiptFileInput.files[0];
                if (!file) {
                    const msg = 'Please upload a payment receipt image before submitting.';
                    showReceiptAlert(msg, 'error');
                    showToast(msg, true);
                    refreshReceiptSubmitState();
                    return;
                }

                const checkAmt = parsePaidAmountAgainstQr(receiptAmountInput?.value, usdTotal, khrTotal);
                if (!checkAmt.matches) {
                    const failMsg = `Payment failed! Paid amount must match QR amount (${formattedUsd} or ${khrTotal.toLocaleString('en-US')} KHR).`;
                    showReceiptAlert(failMsg, 'error');
                    showToast('Payment failed!', true);
                    return;
                }

                showReceiptAlert('QR amount verified! Payment submitted successfully.', 'success');
                markPaymentSuccess('Processing (Paid via KHQR)');
            });

            document.getElementById('cardPayForm')?.addEventListener('submit', (e) => {
                e.preventDefault();
                markPaymentSuccess('Paid via Card');
            });

            document.getElementById('confirmCodBtn')?.addEventListener('click', () => {
                markPaymentSuccess('Confirmed (COD)');
            });

            clearInterval(qrTimerInterval);
            let secondsLeft = 15 * 60;
            qrTimerInterval = setInterval(() => {
                if (secondsLeft <= 0) {
                    clearInterval(qrTimerInterval);
                    return;
                }
                secondsLeft--;
                const m = String(Math.floor(secondsLeft / 60)).padStart(2, '0');
                const s = String(secondsLeft % 60).padStart(2, '0');
                const timerEl = document.getElementById('confQrTimer');
                if (timerEl) timerEl.textContent = `${m}:${s}`;
            }, 1000);
        }

        function renderOrderHistoryView() {
            const container = document.getElementById('ordersListContainer');
            updateOrdersBadge();
            if (!container) return;

            const grouped = getGroupedDailyOrders();
            if (!grouped.length) {
                container.innerHTML = `<div class="bg-white rounded-3xl p-10 text-center text-gray-500 text-xs space-y-2 border border-gray-100 shadow-xs"><i class="fa-solid fa-clock-rotate-left text-3xl text-gray-300"></i><p class="font-bold text-gray-700">No paid orders yet</p><p>Complete payment to record orders in Order History.</p></div>`;
                return;
            }

            container.innerHTML = [...grouped].reverse().map((g) => {
                const items = Array.isArray(g.purchasedItems) ? g.purchasedItems : [];
                const totalQty = items.reduce((s, it) => s + (Number(it.qty) || 1), 0);

                const itemsRowsHtml = items.map((it, idx) => {
                    const qty = Number(it.qty) || 1;
                    const unit = Number(it.price) || 0;
                    const lineAmt = unit * qty;
                    const sz = getSelectedSizeValue(it.size);
                    const imgSrc = it.image || g.firstImage || 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120';

                    return `
                        <div class="flex items-center justify-between gap-3 py-2 border-b border-slate-100 last:border-b-0">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <img src="${imgSrc}" alt="${it.name}" class="w-10 h-10 rounded-xl object-contain bg-slate-50 p-0.5 border border-slate-200 shrink-0">
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-slate-900 truncate">${it.name}</p>
                                    <p class="text-[10px] text-slate-500 font-semibold">Size: <strong>${sz}</strong> • Qty: <strong>x${qty}</strong>${unit > 0 ? ` • $${unit.toFixed(2)}` : ''}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="text-xs font-extrabold text-slate-900">$${lineAmt.toFixed(2)}</span>
                                <button type="button"
                                    class="history-remove-item-btn px-2 py-1 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[10px] font-bold inline-flex items-center gap-1 transition"
                                    data-group-key="${g.groupKey}"
                                    data-item-idx="${idx}"
                                    title="Remove this item">
                                    <i class="fa-solid fa-trash-can text-[10px]"></i>
                                    <span>Remove</span>
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');

                return `
                    <div class="bg-white border border-gray-100 rounded-3xl p-4 sm:p-5 shadow-xs space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="font-black text-xs text-[#0284C7] bg-sky-50 px-3 py-1 rounded-full">${g.code}</span>
                                <span class="text-[11px] font-extrabold text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-full">${totalQty} Item(s)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] font-bold text-slate-600 bg-slate-100 px-3 py-0.5 rounded-full">${g.date}</span>
                            </div>
                        </div>

                        <div class="text-xs text-gray-700 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <span class="font-extrabold text-slate-900">${g.customerName}</span>
                                ${g.customerPhone ? `<span class="text-slate-500"> • ${g.customerPhone}</span>` : ''}
                            </div>
                            ${g.customerAddress ? `<span class="text-xs text-gray-500 truncate max-w-xs">${g.customerAddress}</span>` : ''}
                        </div>

                        <div class="bg-slate-50/70 border border-slate-100 rounded-2xl px-3.5 py-1.5 divide-y divide-slate-100">
                            ${itemsRowsHtml}
                        </div>

                        <div class="pt-1 flex items-center justify-between gap-3 text-xs">
                            <span class="text-[11px] font-semibold text-emerald-600">${g.paymentMethod || 'Paid'}</span>
                            <span class="font-black text-gray-900 text-base shrink-0">$${Number(g.total).toFixed(2)}</span>
                        </div>
                    </div>
                `;
            }).join('');

            container.querySelectorAll('.history-remove-item-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const gKey = btn.getAttribute('data-group-key');
                    const idx = Number(btn.getAttribute('data-item-idx'));
                    if (gKey && Number.isInteger(idx)) {
                        removeItemFromGroupedHistory(gKey, idx);
                    }
                });
            });
        }

        function applyServerUpdatedProducts(updatedProducts) {
            if (!Array.isArray(updatedProducts)) return;
            updatedProducts.forEach((up) => {
                const nextStock = Math.max(0, Number(up.stock ?? 0));
                const pid = String(up.id);
                const nextStatus = nextStock <= 0 ? 'out_of_stock' : 'active';

                summerProductsList.forEach((p) => {
                    if (String(p.id) === pid) {
                        p.stock = nextStock;
                        p.status = nextStatus;
                    }
                });
                [...productsMap.values()].forEach((p) => {
                    if (String(p.id) === pid) {
                        p.stock = nextStock;
                        p.explicitOutOfStock = nextStock <= 0;
                    }
                });
            });
        }

        async function validateAndPlaceOrder() {
            if (!IS_LOGGED_IN) {
                requireAuthForPurchase('place an order');
                return;
            }

            if (!cart.length) { showToast('Your cart is empty'); return; }
            const nameEl = document.getElementById('custName');
            const phoneEl = document.getElementById('custPhone');
            const addrEl = document.getElementById('custAddress');
            const errName = document.getElementById('errName');
            const errPhone = document.getElementById('errPhone');
            const errAddress = document.getElementById('errAddress');
            const nameVal = (nameEl?.value || '').trim();
            const phoneVal = (phoneEl?.value || '').trim();
            const addrVal = (addrEl?.value || '').trim();
            let valid = true;
            if (!nameVal) { errName?.classList.remove('hidden'); valid = false; } else { errName?.classList.add('hidden'); }
            if (phoneVal.length < 6) { errPhone?.classList.remove('hidden'); valid = false; } else { errPhone?.classList.add('hidden'); }
            if (addrVal.length < 4) { errAddress?.classList.remove('hidden'); valid = false; } else { errAddress?.classList.add('hidden'); }
            if (!valid) { showToast('Please fill all required shipping fields'); return; }

            const { grandTotal } = getCartTotals();
            const itemsCount = cart.reduce((s, i) => s + i.qty, 0);
            const firstImage = cart[0]?.image || 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=120';
            const payloadItems = cart.map((item) => {
                const prod = productsMap.get(item.uid);
                const cleanId = String(item.id ?? prod?.id ?? '').replace(/^(summer_|home_|new_|all_|item_|prod_)/i, '');
                return {
                    id: /^\d+$/.test(cleanId) ? Number(cleanId) : (item.id ?? prod?.id ?? null),
                    name: item.name,
                    size: getSelectedSizeValue(item.size),
                    qty: Number(item.qty) || 1,
                };
            });
            const newPurchasedRows = cart.map((item) => ({
                uid: item.uid,
                id: item.id,
                name: item.name,
                price: Number(item.price) || 0,
                image: item.image || firstImage,
                size: getSelectedSizeValue(item.size),
                qty: Number(item.qty) || 1,
            }));
            const itemsSummary = cart.map((item) => `${item.name} [${getSelectedSizeValue(item.size)}] (x${item.qty})`).join(', ');

            let checkoutOk = false;
            try {
                const response = await fetch(CHECKOUT_API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({
                        customer_name: nameVal,
                        customer_phone: phoneVal,
                        customer_address: addrVal,
                        items_summary: itemsSummary,
                        items_count: itemsCount,
                        total: Number(grandTotal.toFixed(2)),
                        items: payloadItems,
                    }),
                });

                if (response.status === 401 || response.status === 419) {
                    requireAuthForPurchase('place an order');
                    return;
                }

                const data = await response.json().catch(() => null);
                if (response.ok && data && data.status) {
                    checkoutOk = true;
                    applyServerUpdatedProducts(data.updated_products);
                }
            } catch {}

            if (!checkoutOk) {
                showToast('Could not save order to database. Please try again.', true);
                return;
            }

            const todayDate = getTodayDateKey();
            const currentTime = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            const customerKey = buildCustomerKey(nameVal, phoneVal);
            const code = formatOrderCode(orders.length + (pendingPaymentOrder ? 1 : 0));

            pendingPaymentOrder = {
                code,
                customerKey,
                customerName: nameVal,
                customerPhone: phoneVal,
                customerAddress: addrVal,
                purchasedItems: newPurchasedRows,
                itemsCount,
                itemsSummary,
                firstImage,
                total: Number(grandTotal.toFixed(2)),
                date: todayDate,
                time: currentTime,
                mergedCount: 1,
                isPaid: false,
            };
            recalculateInvoiceFromItems(pendingPaymentOrder);

            cart = [];
            promoDiscountRate = 0;
            const promoInput = document.getElementById('promoInput');
            const promoMsg = document.getElementById('promoMsg');
            if (promoInput) promoInput.value = '';
            if (promoMsg) promoMsg.classList.add('hidden');
            saveJson(STORAGE_KEYS.cart, cart);
            updateCartBadges();
            updateOrdersBadge();
            renderSummerProducts();
            setFlowStep('confirm');
            showToast(`Order ${code} created! Complete payment to add to Order History.`);
        }

        function updateWishlistBadge() {
            const el = document.getElementById('wishlistCount');
            if (el) el.textContent = String(wishlist.length);
        }

        function renderWishlistModal() {
            const container = document.getElementById('wishlistItemsContainer');
            updateWishlistBadge();
            if (!container) return;
            if (!wishlist.length) {
                container.innerHTML = `<div class="text-center py-10 text-gray-500 text-xs space-y-2"><i class="fa-regular fa-heart text-3xl text-gray-300"></i><p class="font-bold text-gray-700">No favorite items yet</p><p>Tap the heart icon on any product to save it here.</p></div>`;
                return;
            }
            container.innerHTML = wishlist.map((item) => {
                const prod = productsMap.get(item.uid);
                const out = prod ? isProductOutOfStock(prod) : false;
                return `<div class="flex items-center gap-3 bg-gray-50 rounded-2xl p-3 border border-gray-100"><img src="${item.image}" alt="${item.name}" class="w-14 h-14 rounded-xl object-contain bg-white p-0.5 border border-gray-100 shrink-0"><div class="flex-1 min-w-0"><h4 class="text-xs font-bold text-gray-900 truncate">${item.name}</h4><p class="text-xs font-black text-orange-500">$${Number(item.price).toFixed(2)}</p></div>${out
                    ? `<span class="px-2.5 py-1.5 rounded-xl bg-red-100 text-red-600 text-[10px] font-black uppercase">Out of Stock</span>`
                    : `<button type="button" class="wishlist-move-cart-btn px-3 py-1.5 rounded-xl bg-brand-dark text-white text-[11px] font-bold hover:bg-orange-500 transition" data-uid="${item.uid}">Add Cart</button>`
                }<button type="button" class="wishlist-remove-btn text-gray-400 hover:text-red-500 p-1.5" data-uid="${item.uid}" aria-label="Remove favorite"><i class="fa-solid fa-xmark"></i></button></div>`;
            }).join('');
        }

        function toggleWishlist(uid) {
            const prod = productsMap.get(uid);
            if (!prod) return;
            const idx = wishlist.findIndex((w) => w.uid === uid);
            if (idx >= 0) { wishlist.splice(idx, 1); showToast(`Removed "${prod.name}" from favorites`); }
            else { wishlist.push({ uid: prod.uid, name: prod.name, price: prod.price, image: prod.image }); showToast(`Saved "${prod.name}" to favorites`); }
            saveJson(STORAGE_KEYS.wishlist, wishlist);
            updateWishlistBadge();
            renderSummerProducts();
            renderWishlistModal();
        }

        function setProductRating(uid, star) {
            ratings[uid] = Math.max(1, Math.min(5, Number(star) || 5));
            saveJson(STORAGE_KEYS.ratings, ratings);
            renderSummerProducts();
            showToast(`Rated ${ratings[uid]} star${ratings[uid] > 1 ? 's' : ''}`);
        }

        function setProductSwatch(uid, color) {
            swatches[uid] = color;
            saveJson(STORAGE_KEYS.swatches, swatches);
            renderSummerProducts();
        }

        function setProductSize(uid, size) {
            const val = getSelectedSizeValue(size);
            prodSizes[uid] = val;
            saveJson(STORAGE_KEYS.sizes, prodSizes);
            renderSummerProducts();
        }

        // Event Listeners
        document.getElementById('mobileMenuBtn')?.addEventListener('click', () => document.getElementById('mobileMenu')?.classList.toggle('hidden'));

        const searchToggle = document.getElementById('searchToggle');
        const searchBar = document.getElementById('searchBar');
        const searchInput = document.getElementById('searchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');
        const searchResultsBox = document.getElementById('searchResultsBox');
        const searchResultsList = document.getElementById('searchResultsList');
        const searchShopAllLink = document.getElementById('searchShopAllLink');

        searchToggle?.addEventListener('click', () => {
            searchBar?.classList.toggle('hidden');
            if (searchBar && !searchBar.classList.contains('hidden')) setTimeout(() => searchInput?.focus(), 50);
        });

        searchInput?.addEventListener('input', () => {
            searchQuery = searchInput.value || '';
            const q = searchQuery.trim().toLowerCase();
            syncSearchClearButton();
            renderSummerProducts();

            const url = new URL(SHOP_BASE_URL, window.location.origin);
            if (q) url.searchParams.set('search', q);
            if (searchShopAllLink) searchShopAllLink.href = url.toString();

            if (!q) {
                searchResultsBox?.classList.add('hidden');
                return;
            }

            const allNorm = [...productsMap.values()];
            const matches = allNorm.filter((p) =>
                p.name.toLowerCase().includes(q) || p.categoryLower.includes(q)
            );

            searchResultsBox?.classList.remove('hidden');
            if (!searchResultsList) return;
            if (!matches.length) {
                searchResultsList.innerHTML = `<p class="py-4 text-center text-xs text-gray-500">No items found for "<strong>${q}</strong>".</p>`;
                return;
            }

            searchResultsList.innerHTML = matches.map((item) => `
                <div class="py-2.5 px-2 flex items-center justify-between gap-3 hover:bg-gray-50 rounded-xl transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="${item.image}" alt="${item.name}" class="w-11 h-11 rounded-lg object-cover shrink-0">
                        <div class="truncate">
                            <p class="text-xs font-bold text-gray-900 truncate">${item.name}</p>
                            <p class="text-[11px] text-gray-500 capitalize">${item.category} • <span class="text-brand-blue font-bold">$${item.price.toFixed(2)}</span></p>
                        </div>
                    </div>
                    <button type="button" class="add-to-cart-btn shrink-0 text-[11px] font-bold bg-brand-blue text-white px-3 py-1.5 rounded-full hover:bg-sky-600 transition" data-uid="${item.uid}">
                        Add to Cart
                    </button>
                </div>
            `).join('');
        });

        clearSearchBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            searchQuery = '';
            syncSearchClearButton();
            searchResultsBox?.classList.add('hidden');
            if (searchShopAllLink) searchShopAllLink.href = SHOP_BASE_URL;
            renderSummerProducts();
        });

        document.addEventListener('click', (e) => {
            const addBtn = e.target.closest('.add-to-cart-btn');
            if (addBtn) { const uid = addBtn.getAttribute('data-uid'); if (uid) addToCart(uid); return; }
            const wishBtn = e.target.closest('.wishlist-toggle-btn');
            if (wishBtn) { const uid = wishBtn.getAttribute('data-uid'); if (uid) toggleWishlist(uid); return; }
            const starBtn = e.target.closest('.rating-star');
            if (starBtn) { const uid = starBtn.getAttribute('data-uid'); const star = starBtn.getAttribute('data-star'); if (uid && star) setProductRating(uid, star); return; }
            const swatchBtn = e.target.closest('.color-swatch');
            if (swatchBtn) { const uid = swatchBtn.getAttribute('data-uid'); const color = swatchBtn.getAttribute('data-color'); if (uid && color) setProductSwatch(uid, color); return; }
            const sizeBtn = e.target.closest('.size-option-btn');
            if (sizeBtn) { const uid = sizeBtn.getAttribute('data-uid'); const size = sizeBtn.getAttribute('data-size'); if (uid && size) setProductSize(uid, size); }
        });

        document.getElementById('applyPromoBtn')?.addEventListener('click', () => {
            const code = (document.getElementById('promoInput')?.value || '').trim().toUpperCase();
            const msgEl = document.getElementById('promoMsg');
            if (code === 'SUMMER2026') {
                promoDiscountRate = 0.20;
                if (msgEl) { msgEl.textContent = '20% SUMMER2026 discount applied!'; msgEl.classList.remove('hidden', 'text-red-500'); msgEl.classList.add('text-emerald-600'); }
                showToast('20% discount applied!');
            } else {
                promoDiscountRate = 0;
                if (msgEl) { msgEl.textContent = 'Invalid code. Try SUMMER2026 for 20% off.'; msgEl.classList.remove('hidden', 'text-emerald-600'); msgEl.classList.add('text-red-500'); }
            }
            renderCheckoutView();
        });

        document.getElementById('cartBtn')?.addEventListener('click', () => openCheckoutFlow('cart'));
        document.getElementById('backToShopBtn')?.addEventListener('click', closeCheckoutFlow);
        document.getElementById('checkoutFlowBackdrop')?.addEventListener('click', closeCheckoutFlow);

        document.querySelectorAll('.flow-step-btn').forEach((btn) => {
            btn.addEventListener('click', () => { const step = btn.getAttribute('data-step'); if (step) setFlowStep(step); });
        });

        document.getElementById('proceedToCheckoutBtn')?.addEventListener('click', () => {
            if (!IS_LOGGED_IN) { requireAuthForPurchase('proceed to checkout'); return; }
            if (!cart.length) { showToast('Your cart is empty'); return; }
            setFlowStep('checkout');
        });

        document.getElementById('cartItemsContainer')?.addEventListener('change', (e) => {
            const sel = e.target.closest('.cart-size-select');
            if (!sel) return;
            const idx = Number(sel.getAttribute('data-cart-idx'));
            if (Number.isInteger(idx) && cart[idx]) {
                cart[idx].size = getSelectedSizeValue(sel.value);
                saveJson(STORAGE_KEYS.cart, cart);
                renderCartView();
            }
        });

        document.getElementById('cartItemsContainer')?.addEventListener('click', (e) => {
            const qtyBtn = e.target.closest('.cart-qty-btn');
            if (qtyBtn) {
                const idx = Number(qtyBtn.getAttribute('data-cart-idx'));
                const delta = Number(qtyBtn.getAttribute('data-delta')) || 0;
                const item = Number.isInteger(idx) ? cart[idx] : null;
                if (item) {
                    if (delta > 0) {
                        const maxStock = getMaxStockForProduct(item.uid);
                        const totalForProduct = getTotalCartQtyForProductId(item.id ?? item.uid);
                        if (maxStock !== null && Number.isFinite(maxStock) && totalForProduct >= maxStock) {
                            showToast(`Maximum stock reached (${maxStock} available)`);
                            renderCartView();
                            return;
                        }
                    }
                    item.qty += delta;
                    if (item.qty <= 0) cart.splice(idx, 1);
                    saveJson(STORAGE_KEYS.cart, cart);
                    renderCartView();
                }
                return;
            }
            const remBtn = e.target.closest('.cart-remove-btn');
            if (remBtn) {
                const idx = Number(remBtn.getAttribute('data-cart-idx'));
                if (Number.isInteger(idx) && cart[idx]) {
                    cart.splice(idx, 1);
                    saveJson(STORAGE_KEYS.cart, cart);
                    renderCartView();
                }
            }
        });

        document.getElementById('clearCartBtn')?.addEventListener('click', () => {
            cart = []; promoDiscountRate = 0; saveJson(STORAGE_KEYS.cart, cart); renderCartView(); showToast('Cart cleared');
        });

        document.getElementById('placeOrderBtn')?.addEventListener('click', validateAndPlaceOrder);

        const wishlistModal = document.getElementById('wishlistModal');
        document.getElementById('wishlistBtn')?.addEventListener('click', () => { renderWishlistModal(); wishlistModal?.classList.remove('hidden'); wishlistModal?.classList.add('flex'); });
        document.getElementById('closeWishlistBtn')?.addEventListener('click', () => { wishlistModal?.classList.add('hidden'); wishlistModal?.classList.remove('flex'); });
        document.getElementById('wishlistBackdrop')?.addEventListener('click', () => { wishlistModal?.classList.add('hidden'); wishlistModal?.classList.remove('flex'); });

        document.getElementById('wishlistItemsContainer')?.addEventListener('click', (e) => {
            const moveBtn = e.target.closest('.wishlist-move-cart-btn');
            if (moveBtn) {
                if (!IS_LOGGED_IN) { requireAuthForPurchase('add items to cart'); return; }
                const uid = moveBtn.getAttribute('data-uid');
                if (uid) addToCart(uid);
                return;
            }
            const remBtn = e.target.closest('.wishlist-remove-btn');
            if (remBtn) {
                const uid = remBtn.getAttribute('data-uid');
                wishlist = wishlist.filter((w) => w.uid !== uid);
                saveJson(STORAGE_KEYS.wishlist, wishlist);
                updateWishlistBadge();
                renderSummerProducts();
                renderWishlistModal();
            }
        });

        document.getElementById('newsletterForm')?.addEventListener('submit', (e) => {
            e.preventDefault();
            showToast('Thank you for subscribing!');
            e.target.reset();
        });

        // Init
        updateCartBadges();
        updateWishlistBadge();
        updateOrdersBadge();
        renderSummerProducts();
    </script>
</body>
</html>



