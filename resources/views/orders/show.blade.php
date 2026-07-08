<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Commande #{{ $order->order_number }}
            </h2>
            <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Retour aux commandes
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <!-- Informations de la commande -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100 mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Numéro de commande</p>
                            <p class="text-base font-semibold text-gray-900 mt-1">{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Date</p>
                            <p class="text-base font-semibold text-gray-900 mt-1">
                                {{ $order->created_at->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Statut</p>
                            <div class="mt-1">
                                {!! $order->statusBadge() !!}
                            </div>
                        </div>
                    </div>

                    @if($order->notes)
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <p class="text-xs text-gray-400 uppercase tracking-wide">Notes</p>
                            <p class="text-gray-700 mt-1 text-sm">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Articles commandés -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fa-solid fa-boxes-stacked text-gray-400 mr-2"></i>
                        Articles commandés
                    </h3>
                    
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex items-center space-x-4 pb-4 border-b border-gray-100 last:border-0">
                                <div class="shrink-0">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" 
                                             alt="{{ $item->product->name }}" 
                                             class="w-16 h-16 sm:w-20 sm:h-20 object-cover rounded-lg">
                                    @else
                                        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-50 rounded-lg flex items-center justify-center">
                                            <i class="fa-solid fa-image text-gray-300"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h4 class="text-base font-medium text-gray-900 truncate">{{ $item->product->name }}</h4>
                                    <p class="text-sm text-gray-500">Prix unitaire : {{ number_format($item->price, 2) }} €</p>
                                    <p class="text-sm text-gray-500">Quantité : {{ $item->quantity }}</p>
                                </div>

                                <div class="text-right shrink-0">
                                    <p class="text-base font-bold text-gray-900">
                                        {{ number_format($item->subtotal(), 2) }} €
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Total -->
                    <div class="mt-6 pt-6 border-t-2 border-gray-100">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-900">Total</span>
                            <span class="text-2xl font-bold text-[#003857]">
                                {{ number_format($order->total, 2) }} €
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>