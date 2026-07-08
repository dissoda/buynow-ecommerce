<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Gestion des Commandes') }}
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                <i class="fa-solid fa-gauge mr-2"></i>
                Dashboard Admin
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Filtres -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="p-5">
                    <h3 class="text-sm font-semibold text-gray-900 mb-3 flex items-center">
                        <i class="fa-solid fa-filter text-gray-400 mr-2"></i>
                        Filtrer par statut
                    </h3>
                    <form method="GET" action="{{ route('admin.orders') }}" class="flex flex-wrap gap-2">
                        <button type="submit" name="status" value="" 
                                class="px-3.5 py-1.5 text-sm rounded-lg border transition {{ request('status') == '' ? 'bg-[#003857] text-white border-[#003857]' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
                            Toutes <span class="opacity-70">({{ App\Models\Order::count() }})</span>
                        </button>
                        <button type="submit" name="status" value="pending" 
                                class="px-3.5 py-1.5 text-sm rounded-lg border transition {{ request('status') == 'pending' ? 'bg-[#003857] text-white border-[#003857]' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
                            En attente <span class="opacity-70">({{ App\Models\Order::where('status', 'pending')->count() }})</span>
                        </button>
                        <button type="submit" name="status" value="confirmed" 
                                class="px-3.5 py-1.5 text-sm rounded-lg border transition {{ request('status') == 'confirmed' ? 'bg-[#003857] text-white border-[#003857]' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
                            Confirmées <span class="opacity-70">({{ App\Models\Order::where('status', 'confirmed')->count() }})</span>
                        </button>
                        <button type="submit" name="status" value="shipped" 
                                class="px-3.5 py-1.5 text-sm rounded-lg border transition {{ request('status') == 'shipped' ? 'bg-[#003857] text-white border-[#003857]' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
                            Expédiées <span class="opacity-70">({{ App\Models\Order::where('status', 'shipped')->count() }})</span>
                        </button>
                        <button type="submit" name="status" value="delivered" 
                                class="px-3.5 py-1.5 text-sm rounded-lg border transition {{ request('status') == 'delivered' ? 'bg-[#003857] text-white border-[#003857]' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
                            Livrées <span class="opacity-70">({{ App\Models\Order::where('status', 'delivered')->count() }})</span>
                        </button>
                        <button type="submit" name="status" value="cancelled" 
                                class="px-3.5 py-1.5 text-sm rounded-lg border transition {{ request('status') == 'cancelled' ? 'bg-[#003857] text-white border-[#003857]' : 'bg-white text-gray-600 border-gray-200 hover:border-gray-300' }}">
                            Annulées <span class="opacity-70">({{ App\Models\Order::where('status', 'cancelled')->count() }})</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Liste des commandes -->
            @if($orders->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 rounded-full bg-gray-50 flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-box-open text-2xl text-gray-300"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Aucune commande</h3>
                        <p class="text-gray-500">Il n'y a pas de commandes avec ce filtre.</p>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commande</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @foreach($orders as $order)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('orders.show', $order) }}" class="text-[#003857] hover:underline font-medium text-sm">
                                                #{{ $order->order_number }}
                                            </a>
                                            <p class="text-xs text-gray-400">{{ $order->items->sum('quantity') }} article(s)</p>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $order->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $order->user->email }}</div>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $order->created_at->format('d/m/Y') }}</div>
                                            <div class="text-sm text-gray-400">{{ $order->created_at->format('H:i') }}</div>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900">{{ number_format($order->total, 2) }} €</div>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {!! $order->statusBadge() !!}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="text-sm border-gray-200 rounded-lg focus:ring-[#003857] focus:border-[#003857]" onchange="this.form.submit()">
                                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmée</option>
                                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Expédiée</option>
                                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Livrée</option>
                                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Annulée</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        {{ $orders->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>