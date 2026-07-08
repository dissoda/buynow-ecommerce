<footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Colonne 1 : Logo et description -->
            <div>
                <div class="flex items-center mb-3">
                    <img src="{{ asset('images/logo.png') }}" alt="BuyNow" class="h-12 w-auto">
                    <span class="ml-2 text-lg font-bold text-[#003857]">BuyNow</span>
                </div>
                <p class="text-sm text-gray-500 mb-4">
                    Votre boutique en ligne de confiance pour tous vos achats.
                </p>
                <!-- Réseaux sociaux -->
                <div class="flex items-center space-x-3">
                    <a href="#" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-[#003857] hover:text-white transition">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-[#003857] hover:text-white transition">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-[#003857] hover:text-white transition">
                        <i class="fa-brands fa-x-twitter text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 flex items-center justify-center rounded-full bg-gray-100 text-gray-500 hover:bg-[#003857] hover:text-white transition">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Colonne 2 : Liens utiles -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-3">Liens utiles</h3>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-500 hover:text-[#003857] transition">
                            <i class="fa-solid fa-house w-4 mr-1.5"></i>Accueil
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-[#003857] transition">
                            <i class="fa-solid fa-store w-4 mr-1.5"></i>Nos produits
                        </a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-[#003857] transition">
                                <i class="fa-solid fa-gauge w-4 mr-1.5"></i>Mon tableau de bord
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}" class="text-gray-500 hover:text-[#003857] transition">
                                <i class="fa-solid fa-right-to-bracket w-4 mr-1.5"></i>Connexion
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="text-gray-500 hover:text-[#003857] transition">
                                <i class="fa-solid fa-user-plus w-4 mr-1.5"></i>Inscription
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>

            <!-- Colonne 3 : Contact -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-3">Contact</h3>
                <ul class="space-y-3 text-sm text-gray-500">
                    <li class="flex items-center">
                        <i class="fa-solid fa-envelope w-4 mr-2 text-[#003857]"></i>contact@buynow.com
                    </li>
                    <li class="flex items-center">
                        <i class="fa-solid fa-phone w-4 mr-2 text-[#003857]"></i>+229 XX XX XX XX
                    </li>
                    <li class="flex items-center">
                        <i class="fa-solid fa-location-dot w-4 mr-2 text-[#003857]"></i>Cotonou, Bénin
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-200 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} BuyNow. Tous droits réservés.
        </div>
    </div>
</footer>