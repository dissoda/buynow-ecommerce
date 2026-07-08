<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <img src="{{ asset('images/logo.png') }}" alt="BuyNow" class="h-10 w-auto">
                        <span class="ml-2 text-xl font-bold text-[#003857]">BuyNow</span>
                    </a>
                </div>

                <!-- Liens desktop (cachés sur mobile/tablette, visibles à partir de lg) -->
                <div class="hidden lg:flex items-center space-x-6 ml-8">
                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                        <i class="fa-solid fa-store mr-1.5"></i>{{ __('Produits') }}
                    </x-nav-link>

                    @auth
                        @if(!auth()->user()->isAdmin())
                            <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')" class="relative">
                                <i class="fa-solid fa-cart-shopping mr-1.5"></i>{{ __('Panier') }}
                                @if(auth()->user()->cartItemsCount() > 0)
                                    <span class="absolute -top-1.5 -right-3 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                        {{ auth()->user()->cartItemsCount() }}
                                    </span>
                                @endif
                            </x-nav-link>

                            <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                                <i class="fa-solid fa-receipt mr-1.5"></i>{{ __('Mes Commandes') }}
                            </x-nav-link>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')" class="bg-red-50 hover:bg-red-100 rounded-md">
                                <span class="font-bold text-red-600"><i class="fa-solid fa-crown mr-1.5"></i>Admin</span>
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Zone droite (desktop) -->
            <div class="hidden lg:flex lg:items-center lg:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <i class="fa-solid fa-circle-user text-lg mr-2 text-[#003857]"></i>
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('dashboard')">
                                <i class="fa-solid fa-gauge mr-2"></i>{{ __('Tableau de bord') }}
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('profile.edit')">
                                <i class="fa-solid fa-user-pen mr-2"></i>{{ __('Profil') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    <i class="fa-solid fa-right-from-bracket mr-2"></i>{{ __('Déconnexion') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-[#003857] transition">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-[#003857] text-white text-sm font-medium rounded-md hover:bg-[#00263d] transition">
                            Inscription
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Hamburger (mobile/tablette) -->
            <div class="-me-2 flex items-center lg:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu mobile/tablette (contenu complet) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden border-t border-gray-100">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                <i class="fa-solid fa-house mr-2 w-4"></i>{{ __('Accueil') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                <i class="fa-solid fa-store mr-2 w-4"></i>{{ __('Produits') }}
            </x-responsive-nav-link>

            @auth
                @if(!auth()->user()->isAdmin())
                    <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                        <i class="fa-solid fa-cart-shopping mr-2 w-4"></i>{{ __('Panier') }}
                        @if(auth()->user()->cartItemsCount() > 0)
                            <span class="ml-1 bg-red-500 text-white text-xs rounded-full px-2 py-0.5">
                                {{ auth()->user()->cartItemsCount() }}
                            </span>
                        @endif
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                        <i class="fa-solid fa-receipt mr-2 w-4"></i>{{ __('Mes Commandes') }}
                    </x-responsive-nav-link>
                @endif

                @if(auth()->user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                        <span class="font-bold text-red-600"><i class="fa-solid fa-crown mr-2 w-4"></i>Admin</span>
                    </x-responsive-nav-link>
                @endif

                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <i class="fa-solid fa-gauge mr-2 w-4"></i>{{ __('Tableau de bord') }}
                </x-responsive-nav-link>
            @endauth
        </div>

        <!-- Zone compte (mobile/tablette) -->
        <div class="pt-4 pb-3 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        <i class="fa-solid fa-user-pen mr-2 w-4"></i>{{ __('Profil') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            <i class="fa-solid fa-right-from-bracket mr-2 w-4"></i>{{ __('Déconnexion') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="px-4 space-y-2">
                    <a href="{{ route('login') }}" class="block w-full text-center px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-md hover:bg-gray-50 transition">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}" class="block w-full text-center px-4 py-2 bg-[#003857] text-white font-medium rounded-md hover:bg-[#00263d] transition">
                        Inscription
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>