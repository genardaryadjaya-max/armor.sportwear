<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Armor Sportwear') – Custom Jersey Premium</title>
    <meta name="description" content="@yield('description', 'Armor Sportwear – Toko custom jersey premium. Football, futsal, esports, dan training jersey dengan custom nama, nomor, dan badge.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- ===== NAVBAR ===== -->
    <nav class="bg-navy-900 sticky top-0 z-50 shadow-navy" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 bg-brand-yellow rounded-lg flex items-center justify-center shadow-md group-hover:scale-105 transition-transform duration-200">
                        <svg class="w-5 h-5 text-navy-900" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-white font-bold text-base leading-none">ARMOR</span>
                        <div class="text-brand-yellow text-xs font-medium leading-none">SPORTWEAR</div>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="nav-link px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('home') ? 'text-brand-yellow' : '' }}">Home</a>
                    <a href="{{ route('products.index') }}" class="nav-link px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('products.*') ? 'text-brand-yellow' : '' }}">Products</a>
                    <a href="{{ route('bulk-order.index') }}" class="nav-link px-3 py-2 rounded-lg hover:bg-white/10 {{ request()->routeIs('bulk-order.*') ? 'text-brand-yellow' : '' }}">Bulk Order</a>
                    <a href="#about" class="nav-link px-3 py-2 rounded-lg hover:bg-white/10">About</a>
                    <a href="#contact" class="nav-link px-3 py-2 rounded-lg hover:bg-white/10">Contact</a>
                </div>

                <!-- Right side: Cart + Auth -->
                <div class="hidden md:flex items-center gap-3">
                    <!-- Cart Icon -->
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-white/80 hover:text-white hover:bg-white/10 rounded-lg transition-all duration-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-brand-yellow text-navy-900 text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 text-white/80 hover:text-white px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-200">
                                <div class="w-7 h-7 bg-brand-yellow rounded-full flex items-center justify-center">
                                    <span class="text-navy-900 text-xs font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                </div>
                                <span class="text-sm font-medium">{{ Str::words(auth()->user()->name, 1, '') }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.outside="open = false" x-transition
                                 class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-brand-navy transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                        Admin Panel
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                @endif
                                <a href="{{ route('my-orders') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-brand-navy transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    Pesanan Saya
                                </a>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-brand-navy transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Profil
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-2 w-full px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-white/80 hover:text-white px-3 py-2 rounded-lg hover:bg-white/10 transition-all duration-200">Login</a>
                        <a href="{{ route('register') }}" class="btn-primary btn-sm text-sm">Register</a>
                    @endauth
                </div>

                <!-- Mobile hamburger -->
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 text-white/80 hover:text-white rounded-lg hover:bg-white/10 transition-colors">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileOpen" x-transition class="md:hidden pb-4 border-t border-white/10 mt-2 pt-3 space-y-1">
                <a href="{{ route('home') }}" class="block nav-link px-3 py-2.5 rounded-lg hover:bg-white/10">Home</a>
                <a href="{{ route('products.index') }}" class="block nav-link px-3 py-2.5 rounded-lg hover:bg-white/10">Products</a>
                <a href="{{ route('bulk-order.index') }}" class="block nav-link px-3 py-2.5 rounded-lg hover:bg-white/10">Bulk Order</a>
                <a href="{{ route('cart.index') }}" class="block nav-link px-3 py-2.5 rounded-lg hover:bg-white/10 flex items-center gap-2">
                    Cart
                    @if($cartCount > 0)
                        <span class="bg-brand-yellow text-navy-900 text-xs font-bold px-2 py-0.5 rounded-full">{{ $cartCount }}</span>
                    @endif
                </a>
                <div class="border-t border-white/10 pt-3 mt-3">
                    @auth
                        <a href="{{ route('my-orders') }}" class="block nav-link px-3 py-2.5 rounded-lg hover:bg-white/10">Pesanan Saya</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block nav-link px-3 py-2.5 rounded-lg hover:bg-white/10 text-brand-yellow">Admin Panel</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left nav-link px-3 py-2.5 rounded-lg hover:bg-white/10 text-red-400">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block nav-link px-3 py-2.5 rounded-lg hover:bg-white/10">Login</a>
                        <a href="{{ route('register') }}" class="block px-3 py-2.5 text-brand-yellow font-semibold text-sm">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== FLASH MESSAGES ===== -->
    @if(session('success'))
        <div class="fixed top-20 right-4 z-50 max-w-sm w-full" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
            <div class="bg-emerald-600 text-white px-5 py-4 rounded-xl shadow-xl flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <p class="text-sm font-medium">{{ session('success') }}</p>
                <button @click="show = false" class="ml-auto text-white/80 hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-20 right-4 z-50 max-w-sm w-full" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition>
            <div class="bg-red-600 text-white px-5 py-4 rounded-xl shadow-xl flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <p class="text-sm font-medium">{{ session('error') }}</p>
                <button @click="show = false" class="ml-auto text-white/80 hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="fixed top-20 right-4 z-50 max-w-sm w-full" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
            <div class="bg-blue-600 text-white px-5 py-4 rounded-xl shadow-xl flex items-start gap-3">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm font-medium">{{ session('info') }}</p>
            </div>
        </div>
    @endif

    <!-- ===== MAIN CONTENT ===== -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-navy-900 text-white" id="contact">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <!-- Brand -->
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-brand-yellow rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-navy-900" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-bold text-lg leading-none">ARMOR SPORTWEAR</div>
                            <div class="text-brand-yellow text-xs">Custom Jersey Premium</div>
                        </div>
                    </div>
                    <p class="text-white/60 text-sm leading-relaxed mb-5 max-w-xs">
                        Toko custom jersey premium untuk football, futsal, esports, dan training. 
                        Bisa custom nama, nomor, dan badge. Cocok untuk tim, komunitas, dan event kampus.
                    </p>
                    <!-- Social Media -->
                    <div class="flex gap-3">
                        <a href="#" class="w-9 h-9 bg-white/10 hover:bg-brand-yellow hover:text-navy-900 rounded-lg flex items-center justify-center text-white/70 transition-all duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 bg-white/10 hover:bg-brand-yellow hover:text-navy-900 rounded-lg flex items-center justify-center text-white/70 transition-all duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001 12.017.001z"/></svg>
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" class="w-9 h-9 bg-white/10 hover:bg-green-500 rounded-lg flex items-center justify-center text-white/70 hover:text-white transition-all duration-200">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Menu -->
                <div>
                    <h4 class="font-semibold text-sm text-white/90 mb-4 uppercase tracking-wider">Menu</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('home') }}" class="text-white/60 hover:text-white text-sm transition-colors">Home</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-white/60 hover:text-white text-sm transition-colors">Products</a></li>
                        <li><a href="{{ route('bulk-order.index') }}" class="text-white/60 hover:text-white text-sm transition-colors">Bulk Order</a></li>
                        <li><a href="{{ route('cart.index') }}" class="text-white/60 hover:text-white text-sm transition-colors">Cart</a></li>
                        @auth
                        <li><a href="{{ route('my-orders') }}" class="text-white/60 hover:text-white text-sm transition-colors">Pesanan Saya</a></li>
                        @else
                        <li><a href="{{ route('login') }}" class="text-white/60 hover:text-white text-sm transition-colors">Login</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Kontak -->
                <div>
                    <h4 class="font-semibold text-sm text-white/90 mb-4 uppercase tracking-wider">Kontak</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2.5 text-sm text-white/60">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-brand-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>+62 812-3456-7890</span>
                        </li>
                        <li class="flex items-start gap-2.5 text-sm text-white/60">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-brand-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>info@armorsportwear.id</span>
                        </li>
                        <li class="flex items-start gap-2.5 text-sm text-white/60">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-brand-yellow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <span>Jakarta, Indonesia</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="border-t border-white/10 mt-10 pt-6 flex flex-col md:flex-row items-center justify-between gap-3">
                <p class="text-white/40 text-xs">© {{ date('Y') }} Armor Sportwear. All rights reserved.</p>
                <p class="text-white/40 text-xs">Custom jersey premium untuk semua kebutuhan tim dan komunitas.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
