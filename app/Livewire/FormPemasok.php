<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\BahanBaku;
use App\Models\Suppliers;
use App\Models\Categories;
use App\Models\Unit_tefa;
use Illuminate\Support\Facades\Auth;

class FormPemasok extends Component
{
    public $bahanId;
    public $nama_bahan;
    public $unit_tefa_id;
    public $category_id;
    public $kode_bahan;
    public $satuan;
    public $stok;
    public $stok_minimum;

    public $mode = 'create';
    public $unit;

    // ✅ Opsi satuan dropdown
    public array $satuanOptions = [
        'kg', 'gr', 'mg',
        'liter', 'ml',
        'pcs', 'lusin', 'pak',
        'sachet', 'butir',
        'sdm', 'sdt',
    ];

    protected $rules = [
        'nama_bahan'   => 'required|min:3',
        'category_id'  => 'required',
        'kode_bahan'   => 'nullable|string|max:20',
        'satuan'       => 'required|string',
        'stok'         => 'required|numeric|min:0',
        'stok_minimum' => 'nullable|numeric|min:0',
    ];

    public function mount($unit)
    {
        $this->unit = $unit;
        $this->unit_tefa_id = $unit;
    }

    // 🔥 OPEN CREATE MODAL
    #[On('openBahanModal')]
    public function openCreate()
    {
        $this->resetInput();
        $this->mode = 'create';

        $this->dispatch('open-modal', id: 'modal-bahan');
    }

    // 🔥 EDIT
    public function edit($id)
    {
        $data = BahanBaku::findOrFail($id);

        $this->fill([
            'bahanId'      => $data->id,
            'nama_bahan'   => $data->nama_bahan,
            'unit_tefa_id' => $data->unit_tefa_id,
            'category_id'  => $data->category_id,
            'kode_bahan'   => $data->kode_bahan,
            'satuan'       => $data->satuan,
            'stok'         => $data->stok,
            'stok_minimum' => $data->stok_minimum,
        ]);

        $this->mode = 'edit';
        $this->dispatch('open-modal', id: 'modal-bahan');
    }

    // 🔥 SAVE (CREATE + UPDATE)
    public function save()
    {
        $this->validate();

        BahanBaku::updateOrCreate(
            ['id' => $this->bahanId],
            [
                'nama_bahan'   => $this->nama_bahan,
                'unit_tefa_id' => $this->unit_tefa_id,
                'category_id'  => $this->category_id,
                'kode_bahan'   => $this->kode_bahan,
                'satuan'       => $this->satuan,
                'stok'         => $this->stok,
                'stok_minimum' => $this->stok_minimum,
            ]
        );

        $this->dispatch('bahanUpdated');
        $this->resetInput();
        $this->dispatch('close-modal');
        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil!',
            'text'  => 'Data bahan berhasil disimpan'
        ]);
    }

    // 🔥 RESET FORM
    public function resetInput()
    {
        $this->bahanId      = null;
        $this->nama_bahan   = '';
        $this->category_id  = '';
        $this->kode_bahan   = '';
        $this->satuan       = '';
        $this->stok         = '';
        $this->stok_minimum = '';
        $this->unit_tefa_id = $this->unit;
    }

    public function render()
    {
        return view('livewire.form-pemasok', [
            'categories'    => Categories::all(),
            'unitData'      => Unit_tefa::find($this->unit),
            'satuanOptions' => $this->satuanOptions, // ✅ pass ke blade
        ]);
    }
}