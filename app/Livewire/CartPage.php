<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;

class CartPage extends Component
{
    public $show = false;

    protected $listeners = [
        'open-cart' => 'openCart'
    ];

    public function openCart()
    {
        $this->show = true;
    }

    public function closeCart()
    {
        $this->show = false;
    }

    public function increaseQty($id)
    {
        Cart::find($id)?->increment('qty');

        $this->dispatch('cart-updated');
    }

    public function decreaseQty($id)
    {
        $cart = Cart::find($id);

        if ($cart && $cart->qty > 1) {

            $cart->decrement('qty');
        }

        $this->dispatch('cart-updated');
    }

    public function remove($id)
    {
        Cart::find($id)?->delete();

        $this->dispatch('cart-updated');
    }

    public function getCartProperty()
    {
        return Cart::with('product')
            ->where('session_id', session()->getId())
            ->get();
    }

    public function getGrandTotalProperty()
    {
        return $this->cart->sum(function ($item) {

            return $item->qty * $item->product->harga;
        });
    }

    public function updateCatatan($id, $catatan)
    {
        Cart::find($id)?->update(['catatan' => $catatan]);
    }

    public function render()
    {
        return view('livewire.cart-page');
    }
}
