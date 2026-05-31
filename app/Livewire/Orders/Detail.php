<?php

namespace App\Livewire\Orders;

use Livewire\Component;
use App\Models\Orders;
use App\Models\Pengiriman;
use App\Models\Laporan_keuangan;

class Detail extends Component
{
    public $orderId;
    public $order;
    public $payment;
    public $pengiriman;

    public $payment_status;
    public $tanggal_kirim;
    public $resi;
    public $pengiriman_status;

    public $activeTab = 'pembayaran';
    public $successMessage = '';
    public $errorMessage = '';

    public function edit($orderId)
    {
        $this->orderId    = $orderId;
        $this->order      = Orders::with(['payment', 'pengiriman', 'orderItems.product'])->findOrFail($orderId);
        $this->payment    = $this->order->payment;
        $this->pengiriman = $this->order->pengiriman;

        $this->payment_status = $this->payment?->status ?? 'pending';

        if ($this->pengiriman) {
            $this->tanggal_kirim     = $this->pengiriman->tanggal_kirim;
            $this->resi              = $this->pengiriman->resi;
            $this->pengiriman_status = $this->pengiriman->status;
        } else {
            $this->tanggal_kirim     = now()->format('Y-m-d');
            $this->resi              = '';
            $this->pengiriman_status = 'dibuat';
        }

        $this->successMessage = '';
        $this->errorMessage   = '';
        $this->dispatch('modal-open');
    }

    public function updatePaymentStatus()
    {
        $this->validate([
            'payment_status' => 'required|in:pending,verified,rejected',
        ]);

        try {
            if ($this->payment) {
                $this->payment->update(['status' => $this->payment_status]);

                if ($this->payment_status === 'verified') {
                    $this->order->update(['status' => 'dibayar']);
                } elseif ($this->payment_status === 'rejected') {
                    $this->order->update(['status' => 'pending']);
                }

                $this->successMessage = 'Status pembayaran berhasil diperbarui.';
            } else {
                $this->errorMessage = 'Data pembayaran tidak ditemukan.';
            }
        } catch (\Exception $e) {
            $this->errorMessage = 'Terjadi kesalahan: ' . $e->getMessage();
        }

        $this->dispatch('refreshDatatable');
    }

    public function savePengiriman()
    {
        $this->validate([
            'tanggal_kirim'     => 'required|date',
            'resi'              => 'required|string|max:100',
            'pengiriman_status' => 'required|string|max:50',
        ]);

        try {
            Pengiriman::updateOrCreate(
                ['order_id' => $this->orderId],
                [
                    'tanggal_kirim' => $this->tanggal_kirim,
                    'resi'          => $this->resi,
                    'status'        => $this->pengiriman_status,
                ]
            );

            $orderStatus = match ($this->pengiriman_status) {
                'dibuat'     => 'dibayar',
                'dikirim'    => 'dikirim',
                'diterima'   => 'selesai',
                'dibatalkan' => 'pending',
                default      => $this->order->status,
            };

            $this->order->update(['status' => $orderStatus]);

            // ✅ Catat pemasukan ke laporan_keuangan saat order selesai
            // unit_tefa_id diambil dari order agar laporan & dashboard akurat
            if ($orderStatus === 'selesai') {
                $sudahAda = Laporan_keuangan::where('keterangan', 'LIKE', '%ORDER-' . $this->order->id . '%')
                    ->exists();

                if (!$sudahAda) {
                    Laporan_keuangan::create([
                        'tipe'         => 'pemasukan',
                        'unit_tefa_id' => $this->order->unit_tefa_id, // ✅ FIXED
                        'keterangan'   => 'ORDER-' . $this->order->id . ' Penjualan Invoice ' . $this->order->invoice,
                        'nominal'      => $this->order->total,
                        'tanggal'      => now(),
                    ]);
                }
            }

            $this->pengiriman     = Pengiriman::where('order_id', $this->orderId)->first();
            $this->successMessage = 'Data pengiriman berhasil disimpan & status order diperbarui ke "' . ucfirst($orderStatus) . '".';

        } catch (\Exception $e) {
            $this->errorMessage = 'Terjadi kesalahan: ' . $e->getMessage();
        }

        $this->dispatch('refreshDatatable');
    }

    public function closeModal()
    {
        $this->reset([
            'orderId', 'order', 'payment', 'pengiriman',
            'payment_status', 'tanggal_kirim', 'resi',
            'pengiriman_status', 'successMessage', 'errorMessage',
        ]);
        $this->activeTab = 'pembayaran';
        $this->dispatch('modal-close');
    }

    public function render()
    {
        return view('livewire.orders.detail');
    }
}