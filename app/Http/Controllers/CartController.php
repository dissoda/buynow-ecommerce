<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Afficher le panier
     */
    public function index()
    {
        $cartItems = auth()->user()->cartItems()->with('product')->get();
        $total = auth()->user()->cartTotal();
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Ajouter un produit au panier
     */
    public function add(Request $request, Product $product)
    {
        $cartItem = CartItem::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ],
            ['quantity' => 0]
        );

        $cartItem->increment('quantity', $request->input('quantity', 1));

        return redirect()->back()->with('success', 'Produit ajouté au panier !');
    }

    /**
     * Mettre à jour la quantité
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')->with('success', 'Quantité mise à jour !');
    }

    /**
     * Supprimer un article du panier
     */
    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Article supprimé du panier !');
    }

    /**
     * Vider le panier
     */
    public function clear()
    {
        auth()->user()->cartItems()->delete();

        return redirect()->route('cart.index')->with('success', 'Panier vidé !');
    }
}