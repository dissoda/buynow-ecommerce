<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Message de bienvenue -->
            <div class="bg-gradient-to-br from-[#003857] to-[#00263d] overflow-hidden shadow-lg sm:rounded-lg mb-6">
                <div class="p-6 text-white">
                    <h3 class="text-2xl font-bold mb-1">
                        <i class="fa-solid fa-hand-wave mr-2"></i>Bonjour {{ auth()->user()->name }} !
                    </h3>
                    <p class="text-gray-200">Ravi de vous revoir sur BuyNow</p>
                </div>
            </div>

            <!-- Statistiques personnelles -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Mes commandes</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['total_orders'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-receipt text-[#003857] text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Total dépensé</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($stats['total_spent'], 2) }} €</p>
                        </div>
                        <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-euro-sign text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Articles au panier</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['cart_items_count'] }}</p>
                        </div>
                        <div class="w-12 h-12 bg-orange-50 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-cart-shopping text-orange-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Commandes récentes -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Mes dernières commandes</h3>
                        <a href="{{ route('orders.index') }}" class="text-sm font-medium text-[#003857] hover:underline">
                            Voir tout <i class="fa-solid fa-arrow-right ml-1"></i>
                        </a>
                    </div>

                    @if($recentOrders->isEmpty())
                        <div class="text-center py-8">
                            <i class="fa-solid fa-box-open text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500 mb-4">Vous n'avez pas encore passé de commande.</p>
                            <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2 bg-[#003857] text-white text-sm font-medium rounded-lg hover:bg-[#00263d] transition">
                                Découvrir nos produits
                            </a>
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($recentOrders as $order)
                                <a href="{{ route('orders.show', $order) }}" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                    <div>
                                        <p class="font-medium text-gray-900">#{{ $order->order_number }}</p>
                                        <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y') }}</p>
                                    </div>
                                    <div class="text-right">
                                        {!! $order->statusBadge() !!}
                                        <p class="text-sm font-bold text-gray-900 mt-1">{{ number_format($order->total, 2) }} €</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions rapides -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions rapides</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('products.index') }}" class="flex items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition group">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-4">
                                <i class="fa-solid fa-store text-[#003857]"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Voir les produits</p>
                                <p class="text-sm text-gray-600">Parcourir le catalogue</p>
                            </div>
                        </a>

                        <a href="{{ route('cart.index') }}" class="flex items-center p-4 bg-orange-50 hover:bg-orange-100 rounded-lg transition group">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center mr-4">
                                <i class="fa-solid fa-cart-shopping text-orange-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Mon panier</p>
                                <p class="text-sm text-gray-600">Finaliser mes achats</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>