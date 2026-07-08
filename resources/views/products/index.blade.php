<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Nos Produits') }}
            </h2>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-[#003857] rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#00263d] transition">
                        <i class="fa-solid fa-plus mr-2"></i>
                        Ajouter un produit
                    </a>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($products as $product)
                                <tr class="hover:bg-gray-50 transition">
                                    <!-- Image + Nom regroupés -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-14 h-14 object-cover rounded-lg shrink-0">
                                            @else
                                                <div class="w-14 h-14 bg-gray-50 rounded-lg flex items-center justify-center shrink-0">
                                                    <i class="fa-solid fa-image text-gray-300"></i>
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</p>
                                                <p class="text-xs text-gray-400">Réf. #{{ $product->id }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Prix -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-semibold text-gray-900">{{ number_format($product->price, 2) }} €</span>
                                    </td>

                                    <!-- Stock -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $product->stock > 5 ? 'bg-emerald-50 text-emerald-700' : ($product->stock > 0 ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                                            <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $product->stock > 5 ? 'bg-emerald-500' : ($product->stock > 0 ? 'bg-amber-500' : 'bg-red-500') }}"></span>
                                            {{ $product->stock }} unité{{ $product->stock > 1 ? 's' : '' }}
                                        </span>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-4 text-sm">
                                            <a href="{{ route('products.show', $product) }}" class="text-gray-500 hover:text-[#003857] transition inline-flex items-center gap-1">
                                                <i class="fa-regular fa-eye"></i>
                                                <span class="hidden sm:inline">Voir</span>
                                            </a>

                                            @auth
                                                @if($product->stock > 0)
                                                    <form action="{{ route('cart.add', $product) }}" method="POST" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-emerald-600 hover:text-emerald-800 transition inline-flex items-center gap-1 font-medium">
                                                            <i class="fa-solid fa-cart-plus"></i>
                                                            <span class="hidden sm:inline">Ajouter</span>
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-gray-300 inline-flex items-center gap-1">
                                                        <i class="fa-solid fa-ban"></i>
                                                        <span class="hidden sm:inline">Rupture</span>
                                                    </span>
                                                @endif

                                                @if(auth()->user()->isAdmin())
                                                    <a href="{{ route('products.edit', $product) }}" class="text-amber-600 hover:text-amber-800 transition">
                                                        <i class="fa-solid fa-pen"></i>
                                                        <span class="hidden sm:inline">Modifier</span>
                                                    </a>
                                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-500 hover:text-red-700 transition inline-flex items-center gap-1" onclick="return confirm('Êtes-vous sûr ?')">
                                                            <i class="fa-regular fa-trash-can"></i>
                                                            <span class="hidden sm:inline">Supprimer</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <div class="w-16 h-16 rounded-full bg-gray-50 flex items-center justify-center mx-auto mb-4">
                                            <i class="fa-solid fa-box-open text-2xl text-gray-300"></i>
                                        </div>
                                        <p class="text-gray-500 mb-2">Aucun produit disponible.</p>
                                        @auth
                                            @if(auth()->user()->isAdmin())
                                                <a href="{{ route('products.create') }}" class="text-[#003857] hover:underline text-sm font-medium">
                                                    Ajouter le premier produit
                                                </a>
                                            @endif
                                        @endauth
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>