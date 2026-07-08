<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Afficher les commandes de l'utilisateur
     */
    public function index()
    {
        $orders = auth()->user()->orders()->with('items.product')->get();
        
        return view('orders.index', compact('orders'));
    }

    /**
     * Afficher une commande spécifique
     */
    public function show(Order $order)
    {
        // Vérifier que la commande appartient à l'utilisateur (sauf admin)
        if (!auth()->user()->isAdmin() && $order->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }

        $order->load('items.product');
        
        return view('orders.show', compact('order'));
    }

    /**
     * Créer une commande depuis le panier
     */
    public function checkout(Request $request)
    {
        $cartItems = auth()->user()->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide !');
        }

        DB::transaction(function () use ($cartItems) {
            // Créer la commande
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => Order::generateOrderNumber(),
                'total' => auth()->user()->cartTotal(),
                'status' => 'pending',
            ]);

            // Créer les articles de commande
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->product->price,
                ]);

                // Déduire du stock
                $cartItem->product->decrement('stock', $cartItem->quantity);
            }

            // Vider le panier
            auth()->user()->cartItems()->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Commande passée avec succès !');
    }
}