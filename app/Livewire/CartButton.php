<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;

class CartButton extends Component
{
    protected $listeners = [
        'cart-updated' => '$refresh'
    ];

    public function getTotalProperty()
    {
        return Cart::where(
            'session_id',
            session()->getId()
        )->sum('qty');
    }

    public function render()
    {
        return view('livewire.cart-button');
    }
}
