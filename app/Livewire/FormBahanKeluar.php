<?php

namespace App\Livewire;

use App\Models\Bahan_keluar;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\BahanBaku;
use App\Models\Suppliers;
use App\Models\Unit_tefa;

class FormBahanKeluar extends Component
{
    public $bahanKeluarId;

    public $bahan_baku_id;
    public $supplier_id;
    public $qty;
    public $tanggal_keluar;
    public $keterangan;

    public $unit;

    public $mode = 'create';

    protected $rules = [
        'bahan_baku_id'  => 'required',
        'qty'            => 'required|numeric|min:1',
        'tanggal_keluar' => 'required|date',
        'keterangan'     => 'required',
    ];

    public $selectedBahan = null;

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
        $this->selectedBahan = BahanBaku::with(['suppliers', 'unit_tefa', 'categories'])
            ->find($value);
    }

    // OPEN MODAL CREATE
    #[On('openBahanKeluarModal')]
    public function openCreate()
    {
        $this->resetInput();
        $this->mode = 'create';
        $this->dispatch('open-modal', id: 'modal-bahan-keluar');
    }

    // EDIT
    public function edit($id)
    {
        $data = Bahan_keluar::findOrFail($id);

        $this->fill([
            'bahanKeluarId'  => $data->id,
            'bahan_baku_id'  => $data->bahan_baku_id,
            'qty'            => $data->qty,
            'tanggal_keluar' => $data->tanggal_keluar,
            'keterangan'     => $data->keterangan,
        ]);

        $this->mode = 'edit';
        $this->dispatch('open-modal', id: 'modal-bahan-keluar');
    }

    public function save()
    {
        $this->validate();

        $bahan = BahanBaku::findOrFail($this->bahan_baku_id);

        Bahan_keluar::updateOrCreate(
            ['id' => $this->bahanKeluarId],
            [
                'unit_tefa_id'   => $this->unit,    // ✅ simpan unit_tefa_id
                'bahan_baku_id'  => $this->bahan_baku_id,
                'qty'            => $this->qty,
                'tanggal_keluar' => $this->tanggal_keluar,
                'keterangan'     => $this->keterangan,
            ]
        );

        $bahan->decrement('stok', $this->qty);

        $this->dispatch('bahanKeluarUpdated');
        $this->resetInput();
        $this->dispatch('close-modal');

        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil!',
            'text'  => 'Data bahan keluar berhasil disimpan',
        ]);
    }

    // RESET
    public function resetInput()
    {
        $this->bahanKeluarId = null;
        $this->bahan_baku_id = '';
        $this->supplier_id   = '';
        $this->qty           = '';
        $this->tanggal_keluar = '';
        $this->keterangan    = '';
    }

    public function render()
    {
        return view('livewire.form-bahan-keluar', [
            'bahanBaku' => BahanBaku::where('unit_tefa_id', $this->unit)->get(),
            'suppliers' => Suppliers::all(),
            'unitData'  => Unit_tefa::find($this->unit),
        ]);
    }
}