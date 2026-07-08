<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Statistiques principales -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Total Commandes -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Commandes totales</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1.5">{{ $stats['total_orders'] }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-[#003857]/10 flex items-center justify-center">
                            <i class="fa-solid fa-boxes-stacked text-[#003857]"></i>
                        </div>
                    </div>
                </div>

                <!-- Revenus -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Revenus totaux</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1.5">{{ number_format($stats['total_revenue'], 2) }} €</p>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-emerald-50 flex items-center justify-center">
                            <i class="fa-solid fa-sack-dollar text-emerald-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Produits -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Produits actifs</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1.5">{{ $stats['total_products'] }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-indigo-50 flex items-center justify-center">
                            <i class="fa-solid fa-store text-indigo-600"></i>
                        </div>
                    </div>
                </div>

                <!-- Utilisateurs -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-medium">Utilisateurs</p>
                            <p class="text-2xl font-bold text-gray-900 mt-1.5">{{ $stats['total_users'] }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-lg bg-amber-50 flex items-center justify-center">
                            <i class="fa-solid fa-users text-amber-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Commandes par statut -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fa-solid fa-chart-simple text-gray-400 mr-2"></i>
                    Commandes par statut
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
                    <div class="text-center p-4 rounded-lg bg-gray-50">
                        <div class="flex items-center justify-center gap-1.5 mb-1">
                            <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_orders'] }}</p>
                        </div>
                        <p class="text-xs text-gray-500">En attente</p>
                    </div>
                    <div class="text-center p-4 rounded-lg bg-gray-50">
                        <div class="flex items-center justify-center gap-1.5 mb-1">
                            <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['confirmed_orders'] }}</p>
                        </div>
                        <p class="text-xs text-gray-500">Confirmées</p>
                    </div>
                    <div class="text-center p-4 rounded-lg bg-gray-50">
                        <div class="flex items-center justify-center gap-1.5 mb-1">
                            <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['shipped_orders'] }}</p>
                        </div>
                        <p class="text-xs text-gray-500">Expédiées</p>
                    </div>
                    <div class="text-center p-4 rounded-lg bg-gray-50">
                        <div class="flex items-center justify-center gap-1.5 mb-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['delivered_orders'] }}</p>
                        </div>
                        <p class="text-xs text-gray-500">Livrées</p>
                    </div>
                    <div class="text-center p-4 rounded-lg bg-gray-50">
                        <div class="flex items-center justify-center gap-1.5 mb-1">
                            <span class="w-2 h-2 rounded-full bg-red-400"></span>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['cancelled_orders'] }}</p>
                        </div>
                        <p class="text-xs text-gray-500">Annulées</p>
                    </div>
                </div>
            </div>

            <!-- Commandes récentes -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-base font-semibold text-gray-900 flex items-center">
                        <i class="fa-regular fa-clock text-gray-400 mr-2"></i>
                        Commandes récentes
                    </h3>
                    <a href="{{ route('admin.orders') }}" class="text-sm font-medium text-[#003857] hover:underline">
                        Voir toutes <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                    </a>
                </div>

                @if($recentOrders->isEmpty())
                    <p class="text-sm text-gray-500 text-center py-6">Aucune commande pour le moment.</p>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($recentOrders as $order)
                            <a href="{{ route('orders.show', $order) }}" class="flex items-center justify-between py-3 hover:bg-gray-50 -mx-2 px-2 rounded-lg transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-receipt text-gray-400 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">#{{ $order->order_number }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->user->name }} · {{ $order->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    {!! $order->statusBadge() !!}
                                    <p class="text-sm font-semibold text-gray-900 mt-1">{{ number_format($order->total, 2) }} €</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Alerte stock faible -->
            @if($stats['low_stock_products'] > 0)
                <div class="bg-red-50 border border-red-100 rounded-xl p-4 flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-triangle-exclamation text-red-500"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-red-800">Alerte stock faible</p>
                        <p class="text-sm text-red-600">{{ $stats['low_stock_products'] }} produit(s) ont un stock inférieur à 5 unités.</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="text-sm font-medium text-red-700 hover:underline whitespace-nowrap">
                        Gérer <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>