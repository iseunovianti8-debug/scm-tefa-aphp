<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Distribution;
use App\Models\Distributions;
use App\Models\Product;
use App\Models\Products;
use App\Models\Unit_tefa;

class FormDistribusi extends Component
{
    public $distribusiId;

    public $product_id        = '';
    public $qty               = '';
    public $tujuan            = '';
    public $tanggal_distribusi = '';

    public $unit;


    public $mode = 'create';

    protected function rules()
    {
        return [
            'product_id'         => 'required|exists:products,id',
            'qty'                => 'required|integer|min:1',
            'tujuan'             => 'required|string|max:255',
            'tanggal_distribusi' => 'required|date',
        ];
    }

    protected $messages = [
        'product_id.required'         => 'Produk wajib dipilih.',
        'product_id.exists'           => 'Produk tidak ditemukan.',
        'qty.required'                => 'Jumlah wajib diisi.',
        'qty.integer'                 => 'Jumlah harus berupa angka.',
        'qty.min'                     => 'Jumlah minimal 1.',
        'tujuan.required'             => 'Tujuan wajib diisi.',
        'tanggal_distribusi.required' => 'Tanggal distribusi wajib diisi.',
        'tanggal_distribusi.date'     => 'Format tanggal tidak valid.',
    ];

    public function mount($unit)
    {
        $this->unit = $unit;
    }

    #[On('openDistribusiModal')]
    public function openCreate()
    {
        $this->resetInput();
        $this->mode = 'create';
        $this->dispatch('open-modal', id: 'modal-distribusi');
    }

    public function edit($id)
    {
        $data = Distributions::findOrFail($id);

        $this->fill([
            'distribusiId'       => $data->id,
            'product_id'         => $data->product_id,
            'qty'                => $data->qty,
            'tujuan'             => $data->tujuan,
            'tanggal_distribusi' => $data->tanggal_distribusi,
        ]);

        $this->mode = 'edit';
        $this->dispatch('open-modal', id: 'modal-distribusi');
    }

    public function save()
    {
        $this->validate();

        if ($this->mode === 'edit') {
            Distributions::findOrFail($this->distribusiId)->update([
                'product_id'         => $this->product_id,
                'qty'                => $this->qty,
                'tujuan'             => $this->tujuan,
                'tanggal_distribusi' => $this->tanggal_distribusi,
            ]);
        } else {
            // ← ini yang kurang
            Distributions::create([
                'product_id'         => $this->product_id,
                'qty'                => $this->qty,
                'tujuan'             => $this->tujuan,
                'tanggal_distribusi' => $this->tanggal_distribusi,
            ]);
        }

        $this->dispatch('distribusiUpdated');
        $this->resetInput();
        $this->dispatch('close-modal');

        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil!',
            'text'  => 'Data distribusi berhasil disimpan.',
        ]);
    }


    public function delete($id)
    {
        Distributions::findOrFail($id)->delete();

        $this->dispatch('distribusiUpdated');

        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Dihapus!',
            'text'  => 'Data distribusi berhasil dihapus.',
        ]);
    }

    public function resetInput()
    {
        $this->distribusiId       = null;
        $this->product_id         = '';
        $this->qty                = '';
        $this->tujuan             = '';
        $this->tanggal_distribusi = '';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.form-distribusi', [
            'unitData' => Unit_tefa::find($this->unit),
        ]);
    }
}
