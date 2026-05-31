<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Payments;
use App\Models\Orders;

class PaymentModal extends Component
{
    use WithFileUploads;

    public $show = false;
    public $order_id;
    public $metode;
    public $jumlah;
    public $bukti_bayar;
    public $showSuccess = false;


    public $orderId; // terima dari luar

    public function mount($orderId = null)
    {
        $this->orderId = $orderId;
    }

    public function openModal($orderId = null)
    {
        $order = Orders::findOrFail($orderId);

        $this->order_id = $order->id;
        $this->metode   = $order->payment_method;
        $this->jumlah   = $order->total;
        $this->show     = true;
    }

    public function closeModal()
    {
        $this->reset(['show', 'metode', 'jumlah', 'bukti_bayar']);
    }


    public function submit()
    {
        $this->validate([
            'bukti_bayar' => 'required|image|max:2048',
        ]);

        $file = $this->bukti_bayar->store('bukti', 'public');

        Payments::create([
            'order_id'      => $this->order_id,
            'metode'        => $this->metode,
            'jumlah'        => $this->jumlah,
            'bukti_bayar'   => $file,
            'status'        => 'pending',
            'tanggal_bayar' => now(),
        ]);


        // tutup modal payment, buka modal sukses
        $this->show        = false;
        $this->showSuccess = true;

        $this->dispatch('payment-success');
    }

    public function closeSuccess()
    {
        $this->reset(['showSuccess', 'metode', 'jumlah', 'bukti_bayar', 'order_id']);
    }

    public function render()
    {
        return view('livewire.payment-modal');
    }
}
