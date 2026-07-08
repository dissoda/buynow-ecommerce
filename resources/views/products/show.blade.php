<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $product->name }}
            </h2>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Image du produit -->
                        <div>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-96 object-cover rounded-lg shadow-lg">
                            @else
                                <div class="w-full h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <span class="text-gray-400 text-6xl">📷</span>
                                </div>
                            @endif
                        </div>

                        <!-- Détails du produit -->
                        <div class="space-y-6">
                            <!-- Nom -->
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
                            </div>

                            <!-- Prix -->
                            <div>
                                <p class="text-sm text-gray-500 uppercase tracking-wide">Prix</p>
                                <p class="text-4xl font-bold text-blue-600">{{ number_format($product->price, 2) }} €</p>
                            </div>

                            <!-- Stock -->
                            <div>
                                <p class="text-sm text-gray-500 uppercase tracking-wide">Disponibilité</p>
                                @if($product->stock > 0)
                                    <p class="text-lg font-semibold text-green-600">
                                        ✅ En stock ({{ $product->stock }} unités)
                                    </p>
                                @else
                                    <p class="text-lg font-semibold text-red-600">
                                        ❌ Rupture de stock
                                    </p>
                                @endif
                            </div>

                            <!-- Description -->
                            <div>
                                <p class="text-sm text-gray-500 uppercase tracking-wide mb-2">Description</p>
                                <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                            </div>

                            <!-- Dates -->
                            <div class="pt-4 border-t border-gray-200">
                                <p class="text-sm text-gray-500">
                                    Ajouté le : {{ $product->created_at->format('d/m/Y à H:i') }}
                                </p>
                                @if($product->updated_at != $product->created_at)
                                    <p class="text-sm text-gray-500">
                                        Dernière modification : {{ $product->updated_at->format('d/m/Y à H:i') }}
                                    </p>
                                @endif
                            </div>

                            <!-- Actions Admin -->
                            @auth
                                @if(auth()->user()->isAdmin())
                                    <div class="flex space-x-3 pt-4">
                                        <a href="{{ route('products.edit', $product) }}" 
                                           class="flex-1 text-center px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition">
                                            Modifier
                                        </a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="flex-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="w-full px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition" 
                                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>