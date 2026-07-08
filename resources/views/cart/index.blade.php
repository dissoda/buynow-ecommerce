<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Mon Panier') }}
            </h2>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-[#003857] rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#00263d] transition">
                <i class="fa-solid fa-cart-shopping mr-2"></i>
                Continuer mes achats
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if($cartItems->isEmpty())
                <!-- Panier vide -->
                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 rounded-full bg-gray-50 flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-cart-shopping text-2xl text-gray-300"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Votre panier est vide</h3>
                        <p class="text-gray-500 mb-6">Ajoutez des produits pour commencer vos achats !</p>
                        <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-[#003857] text-white text-sm font-medium rounded-lg hover:bg-[#00263d] transition">
                            Découvrir nos produits
                        </a>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Liste des articles -->
                    <div class="lg:col-span-2 space-y-4">
                        @foreach($cartItems as $item)
                            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                                <div class="p-5 sm:p-6">
                                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                        <!-- Image du produit -->
                                        <div class="shrink-0">
                                            @if($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="w-20 h-20 sm:w-24 sm:h-24 object-cover rounded-lg">
                                            @else
                                                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-50 rounded-lg flex items-center justify-center">
                                                    <i class="fa-solid fa-image text-gray-300"></i>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Détails du produit -->
                                        <div class="flex-1 min-w-0 w-full">
                                            <h3 class="text-base font-semibold text-gray-900 truncate">{{ $item->product->name }}</h3>
                                            <p class="text-sm text-gray-500 mt-1 line-clamp-1">{{ Str::limit($item->product->description, 100) }}</p>
                                            <p class="text-base font-bold text-[#003857] mt-2">{{ number_format($item->product->price, 2) }} €</p>
                                        </div>

                                        <!-- Quantité et actions -->
                                        <div class="flex flex-row sm:flex-col items-center sm:items-end justify-between sm:justify-start w-full sm:w-auto gap-2 sm:gap-2 pt-3 sm:pt-0 border-t sm:border-0 border-gray-100">
                                            <!-- Formulaire de quantité -->
                                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="quantity-{{ $item->id }}" class="text-sm text-gray-500">Qté :</label>
                                                <input type="number" 
                                                       id="quantity-{{ $item->id }}"
                                                       name="quantity" 
                                                       value="{{ $item->quantity }}" 
                                                       min="1" 
                                                       max="{{ $item->product->stock }}"
                                                       class="w-16 px-2 py-1.5 border border-gray-200 rounded-lg text-center text-sm focus:ring-[#003857] focus:border-[#003857]">
                                                <button type="submit" class="text-[#003857] hover:underline text-sm font-medium whitespace-nowrap">
                                                    Mettre à jour
                                                </button>
                                            </form>

                                            <!-- Sous-total -->
                                            <p class="text-base font-bold text-gray-900 sm:mt-1">
                                                {{ number_format($item->subtotal(), 2) }} €
                                            </p>

                                            <!-- Bouton supprimer -->
                                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium inline-flex items-center gap-1">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                    <span class="hidden sm:inline">Supprimer</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Récapitulatif -->
                    <div class="lg:col-span-1">
                        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 sticky top-20">
                            <div class="p-6">
                                <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center">
                                    <i class="fa-solid fa-receipt text-gray-400 mr-2"></i>
                                    Récapitulatif
                                </h3>
                                
                                <div class="space-y-3 mb-4">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Sous-total</span>
                                        <span class="font-medium text-gray-900">{{ number_format($total, 2) }} €</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-500">Livraison</span>
                                        <span class="font-medium text-emerald-600">Gratuite</span>
                                    </div>
                                    <div class="border-t border-gray-100 pt-3">
                                        <div class="flex justify-between items-center">
                                            <span class="text-base font-semibold text-gray-900">Total</span>
                                            <span class="text-xl font-bold text-[#003857]">{{ number_format($total, 2) }} €</span>
                                        </div>
                                    </div>
                                </div>

                                <form action="{{ route('orders.checkout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-[#003857] text-white py-3 rounded-lg hover:bg-[#00263d] transition font-semibold mb-3 flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-lock"></i>
                                        Passer la commande
                                    </button>
                                </form>

                                <form action="{{ route('cart.clear') }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="w-full bg-red-50 text-red-600 py-2.5 rounded-lg hover:bg-red-100 transition text-sm font-medium"
                                            onclick="return confirm('Êtes-vous sûr de vouloir vider le panier ?')">
                                        Vider le panier
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>