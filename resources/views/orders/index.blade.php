<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Mes Commandes') }}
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

            @if($orders->isEmpty())
                <!-- Aucune commande -->
                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 rounded-full bg-gray-50 flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-box-open text-2xl text-gray-300"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucune commande</h3>
                        <p class="text-gray-500 mb-6">Vous n'avez pas encore passé de commande.</p>
                        <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-[#003857] text-white text-sm font-medium rounded-lg hover:bg-[#00263d] transition">
                            Découvrir nos produits
                        </a>
                    </div>
                </div>
            @else
                <!-- Liste des commandes -->
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 hover:shadow-md transition">
                            <div class="p-6">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <!-- Informations de la commande -->
                                    <div class="flex-1">
                                        <div class="flex flex-wrap items-center gap-3">
                                            <div>
                                                <h3 class="text-base font-semibold text-gray-900">
                                                    #{{ $order->order_number }}
                                                </h3>
                                                <p class="text-sm text-gray-500">
                                                    {{ $order->created_at->format('d/m/Y à H:i') }}
                                                </p>
                                            </div>
                                            <div>
                                                {!! $order->statusBadge() !!}
                                            </div>
                                        </div>

                                        <!-- Aperçu des produits -->
                                        <div class="mt-4 flex items-center space-x-2">
                                            @foreach($order->items->take(3) as $item)
                                                @if($item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" 
                                                         alt="{{ $item->product->name }}" 
                                                         class="w-11 h-11 object-cover rounded-lg border border-gray-100">
                                                @endif
                                            @endforeach
                                            @if($order->items->count() > 3)
                                                <span class="text-sm text-gray-400">
                                                    +{{ $order->items->count() - 3 }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Total et actions -->
                                    <div class="text-left sm:text-right space-y-2 shrink-0">
                                        <p class="text-xl font-bold text-gray-900">
                                            {{ number_format($order->total, 2) }} €
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $order->items->sum('quantity') }} article(s)
                                        </p>
                                        <a href="{{ route('orders.show', $order) }}" 
                                           class="inline-flex items-center px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-700 transition text-sm">
                                            Détails <i class="fa-solid fa-chevron-right ml-1.5 text-xs"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>