<div>

  <a href="#" class="cart-link" wire:click="$dispatch('open-cart')">

    <i class='bx bx-cart'></i>

    <span class="cart-badge">

      {{ $this->total }}

    </span>

  </a>

</div>
