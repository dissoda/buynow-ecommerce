<x-app-layout>
    <!-- Hero Section -->
    <div class="bg-gradient-to-br from-[#003857] to-[#00263d] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="max-w-2xl">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight mb-4">
                    Bienvenue sur <span class="text-[#4FC3F7]">BuyNow</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-200 mb-8">
                    Découvrez notre sélection de produits de qualité, livrés rapidement où que vous soyez.
                </p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('products.index') }}" 
                       class="inline-flex items-center justify-center px-6 py-3 bg-white text-[#003857] font-semibold rounded-lg hover:bg-gray-100 transition">
                        <i class="fa-solid fa-bag-shopping mr-2"></i>
                        Découvrir nos produits
                    </a>
                    @guest
                        <a href="{{ route('register') }}" 
                           class="inline-flex items-center justify-center px-6 py-3 border border-white text-white font-semibold rounded-lg hover:bg-white/10 transition">
                            <i class="fa-solid fa-user-plus mr-2"></i>
                            Créer un compte
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>

    <!-- Produits en vedette -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Nos derniers produits</h2>
                <p class="text-gray-500 mt-1">{{ $totalProducts }} produit(s) disponible(s) dans notre catalogue</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-[#003857] font-medium hover:underline whitespace-nowrap">
                Voir tout le catalogue <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

        @if($featuredProducts->isEmpty())
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <i class="fa-solid fa-box-open text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Aucun produit disponible pour le moment. Revenez bientôt !</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <a href="{{ route('products.show', $product) }}" 
                       class="group bg-white rounded-lg shadow-sm hover:shadow-lg transition overflow-hidden">
                        <!-- Image -->
                        <div class="aspect-square bg-gray-100 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fa-solid fa-image text-4xl text-gray-300"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Infos -->
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-900 truncate">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $product->stock }} en stock
                            </p>
                            <p class="text-lg font-bold text-[#003857] mt-2">
                                {{ number_format($product->price, 2) }} €
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Pourquoi nous choisir -->
    <div class="bg-white border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <h2 class="text-2xl font-bold text-gray-900 text-center mb-10">Pourquoi choisir BuyNow ?</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-14 h-14 bg-[#003857]/10 text-[#003857] rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-truck-fast text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Livraison rapide</h3>
                    <p class="text-sm text-gray-500">Vos commandes traitées et livrées dans les meilleurs délais.</p>
                </div>

                <div class="text-center">
                    <div class="w-14 h-14 bg-[#003857]/10 text-[#003857] rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-shield-halved text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Paiement sécurisé</h3>
                    <p class="text-sm text-gray-500">Vos informations et transactions sont protégées.</p>
                </div>

                <div class="text-center">
                    <div class="w-14 h-14 bg-[#003857]/10 text-[#003857] rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-headset text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Support client</h3>
                    <p class="text-sm text-gray-500">Une équipe disponible pour répondre à vos questions.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>