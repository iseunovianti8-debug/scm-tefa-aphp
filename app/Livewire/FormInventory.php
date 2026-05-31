<?php

namespace App\Livewire;

use App\Models\Bahan_masuk;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\BahanBaku;
use App\Models\Suppliers;
use App\Models\Unit_tefa;
use Illuminate\Support\Facades\Auth;

class FormInventory extends Component
{
    public $bahanMasukId;

    public $bahan_baku_id;
    public $supplier_id;
    public $qty;
    public $tanggal_masuk;
    public $harga_beli;
    public $invoice_supplier;
    public $total;
    public $status = 'pending';
    public $catatan;

    public $unit;
    public $mode = 'create';
    public $selectedBahan = null;

    protected $rules = [
        'bahan_baku_id'    => 'required',
        'qty'              => 'required|numeric|min:1',
        'tanggal_masuk'    => 'required|date',
        'harga_beli'       => 'required|numeric|min:0',
        'invoice_supplier' => 'nullable|string|max:255',
        'status'           => 'required|in:pending,datang',
        'catatan'          => 'nullable|string',
    ];

    public $selectedStatusId = null;

    public function confirmStatus($id)
    {
        $this->selectedStatusId = $id;
        $this->dispatch('open-modal', id: 'modal-status');
    }

    public function updateStatus($id, $status)
    {
        $bahanMasuk = Bahan_masuk::findOrFail($id);
        $bahanMasuk->update(['status' => $status]);

        if ($status === 'datang') {
            BahanBaku::find($bahanMasuk->bahan_baku_id)?->increment('stok', $bahanMasuk->qty);
        }

        $this->selectedStatusId = null;
        $this->dispatch('close-modal');
        $this->dispatch('bahanMasukUpdated');
        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil!',
            'text'  => 'Status diperbarui & stok bertambah',
        ]);
    }

    public function mount($unit)
    {
        $this->unit = $unit;
    }

    public function getBahanBakuProperty()
    {
        return BahanBaku::where('unit_tefa_id', $this->unit)->get();
    }

    public function updatedBahanBakuId($value)
    {
        $this->selectedBahan = BahanBaku::with(['unit_tefa', 'categories'])
            ->find($value);
    }

    public function updatedQty($value)
    {
        $this->hitungTotal();
    }

    public function updatedHargaBeli($value)
    {
        $this->hitungTotal();
    }

    private function hitungTotal()
    {
        $qty       = is_numeric($this->qty) ? (float) $this->qty : 0;
        $hargaBeli = is_numeric($this->harga_beli) ? (float) $this->harga_beli : 0;
        $this->total = $qty * $hargaBeli;
    }

    #[On('openBahanMasukModal')]
    public function openCreate()
    {
        $this->resetInput();
        $this->mode = 'create';
        $this->dispatch('open-modal', id: 'modal-bahan');
    }

    public function edit($id)
    {
        $data = Bahan_masuk::findOrFail($id);

        $this->fill([
            'bahanMasukId'     => $data->id,
            'bahan_baku_id'    => $data->bahan_baku_id,
            'supplier_id'      => $data->supplier_id,
            'qty'              => $data->qty,
            'tanggal_masuk'    => $data->tanggal_masuk,
            'harga_beli'       => $data->harga_beli,
            'invoice_supplier' => $data->invoice_supplier,
            'total'            => $data->total,
            'status'           => $data->status,
            'catatan'          => $data->catatan,
        ]);

        $this->selectedBahan = BahanBaku::with(['unit_tefa', 'categories'])
            ->find($data->bahan_baku_id);

        $this->mode = 'edit';
        $this->dispatch('open-modal', id: 'modal-bahan');
    }

    public function save()
    {
        $this->hitungTotal();
        $this->validate();

        $bahanMasuk = Bahan_masuk::updateOrCreate(
            ['id' => $this->bahanMasukId],
            [
                'unit_tefa_id'     => $this->unit,   // ✅ simpan unit_tefa_id
                'bahan_baku_id'    => $this->bahan_baku_id,
                'supplier_id'      => $this->supplier_id,
                'qty'              => $this->qty,
                'tanggal_masuk'    => $this->tanggal_masuk,
                'harga_beli'       => $this->harga_beli,
                'invoice_supplier' => $this->invoice_supplier,
                'total'            => $this->total,
                'status'           => $this->status,
                'catatan'          => $this->catatan,
                'created_by'       => Auth::id() ?? 1,
            ]
        );

        // Catat pengeluaran ke laporan keuangan (hanya saat create)
        if (!$this->bahanMasukId) {
            \App\Models\Laporan_keuangan::create([
                'tipe'         => 'pengeluaran',
                'unit_tefa_id' => $this->unit,       // ✅ simpan unit_tefa_id
                'keterangan'   => 'BM-' . $bahanMasuk->id . ' Pembelian ' . $this->selectedBahan?->nama_bahan,
                'nominal'      => $this->total,
                'tanggal'      => $this->tanggal_masuk,
            ]);
        }

        $this->dispatch('bahanMasukUpdated');
        $this->resetInput();
        $this->dispatch('close-modal');
        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil!',
            'text'  => 'Data bahan masuk berhasil disimpan',
        ]);
    }

    public function resetInput()
    {
        $this->bahanMasukId    = null;
        $this->bahan_baku_id   = '';
        $this->supplier_id     = '';
        $this->qty             = '';
        $this->tanggal_masuk   = '';
        $this->harga_beli      = '';
        $this->invoice_supplier = '';
        $this->total           = '';
        $this->status          = 'pending';
        $this->catatan         = '';
        $this->selectedBahan   = null;
    }

    public function render()
    {
        return view('livewire.form-inventory', [
            'bahanBaku' => BahanBaku::where('unit_tefa_id', $this->unit)->get(),
            'suppliers' => Suppliers::all(),
            'unitData'  => Unit_tefa::find($this->unit),
        ]);
    }
}