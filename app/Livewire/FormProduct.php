<?php

namespace App\Livewire;

use App\Models\Categories;
use App\Models\Products;
use App\Models\Unit_tefa;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;

class FormProduct extends Component
{
    use WithFileUploads;

    public $productId;

    public $unit_tefa_id;
    public $category_id;
    public $nama_produk;
    public $deskripsi;
    public $harga;
    public $stok;
    public $foto;
    public $fotoLama;
    public $status = 'aktif';

    public $mode = 'create';

    protected function rules()
    {
        return [
            'unit_tefa_id' => 'required|exists:unit_tefa,id',
            'category_id' => 'required|exists:categories,id',
            'nama_produk'  => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'harga'        => 'required|numeric|min:0',
            'stok'         => 'required|numeric|min:0',
            'foto'         => $this->mode === 'create' ? 'nullable|image|max:2048' : 'nullable|image|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ];
    }

    public function getUnitTefaProperty()
    {
        return Unit_tefa::all();
    }

    public function getKategoriProperty()
    {
        return Categories::when($this->unit_tefa_id, function ($q) {
            $q->where('unit_tefa_id', $this->unit_tefa_id);
        })->get();
    }

    #[On('openProductModal')]
    public function openCreate()
    {
        $this->resetInput();
        $this->mode = 'create';
        $this->dispatch('open-modal', id: 'modal-product');
    }

    public function edit($id)
    {
        $data = Products::findOrFail($id);

        $this->fill([
            'productId'   => $data->id,
            'unit_tefa_id' => $data->unit_tefa_id,
            'category_id' => $data->category_id,
            'nama_produk' => $data->nama_produk,
            'deskripsi'   => $data->deskripsi,
            'harga'       => $data->harga,
            'stok'        => $data->stok,
            'fotoLama'    => $data->foto,
            'status'      => $data->status,
        ]);

        $this->mode = 'edit';
        $this->dispatch('open-modal', id: 'modal-product');
    }

    public function save()
    {
        $this->validate();

        $fotoPath = $this->fotoLama;

        if ($this->foto) {
            $fotoPath = $this->foto->store('products', 'public');
        }

        Products::updateOrCreate(
            ['id' => $this->productId],
            [
                'unit_tefa_id' => $this->unit_tefa_id,
                'category_id'  => $this->category_id,
                'nama_produk'  => $this->nama_produk,
                'deskripsi'    => $this->deskripsi,
                'harga'        => $this->harga,
                'stok'         => $this->stok,
                'foto'         => $fotoPath,
                'status'       => $this->status,
            ]
        );


        $this->dispatch('productUpdated');
        $this->resetInput();
        $this->dispatch('close-modal');

        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil!',
            'text'  => 'Data product berhasil disimpan'
        ]);
    }

    public function resetInput()
    {
        $this->productId   = null;
        $this->unit_tefa_id = '';
        $this->category_id = '';
        $this->nama_produk = '';
        $this->deskripsi   = '';
        $this->harga       = '';
        $this->stok        = '';
        $this->foto        = null;
        $this->fotoLama    = null;
        $this->status      = 'aktif';
    }

    public function render()
    {
        return view('livewire.form-product');
    }
}
