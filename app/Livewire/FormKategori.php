<?php

namespace App\Livewire;

use App\Models\Categories;
use App\Models\Unit_tefa;
use Livewire\Component;
use Livewire\Attributes\On;

class FormKategori extends Component
{
    public $kategoriId;

    public $unit_tefa_id;
    public $nama_kategori;
    public $tipe = 'produk';

    public $isOpen = false;
    public $mode = 'create';

    protected $rules = [
        'unit_tefa_id' => 'required|exists:unit_tefa,id',
        'nama_kategori' => 'required|min:3',
        'tipe' => 'required|in:bahan,produk',
    ];

    // OPEN MODAL CREATE
    #[On('openKategoriModal')]
    public function openCreate()
    {
        $this->resetInput();

        $this->mode = 'create';
        $this->isOpen = true;

        $this->dispatch('open-modal', id: 'modal-kategori');
    }

    // EDIT DATA
    public function edit($id)
    {
        $kategori = Categories::findOrFail($id);

        $this->fill([
            'kategoriId' => $kategori->id,
            'unit_tefa_id' => $kategori->unit_tefa_id,
            'nama_kategori' => $kategori->nama_kategori,
            'tipe' => $kategori->tipe,
        ]);

        $this->mode = 'edit';

        $this->dispatch('open-modal', id: 'modal-kategori');
    }

    // CLOSE MODAL
    public function closeModal()
    {
        $this->isOpen = false;
    }

    // RESET FORM
    public function resetInput()
    {
        $this->kategoriId = null;
        $this->unit_tefa_id = '';
        $this->nama_kategori = '';
        $this->tipe = 'produk';
    }

    // SAVE DATA
    public function save()
    {
        $this->validate();

        Categories::updateOrCreate(
            ['id' => $this->kategoriId],
            [
                'unit_tefa_id' => $this->unit_tefa_id,
                'nama_kategori' => $this->nama_kategori,
                'tipe' => $this->tipe,
            ]
        );

        // refresh datatable
        $this->dispatch('kategoriAdded');

        // reset form
        $this->resetInput();

        // close modal
        $this->dispatch('close-modal');

        // alert sukses
        $this->dispatch('swal', [
            'icon' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Kategori berhasil disimpan'
        ]);
    }

    public function render()
    {
        return view('livewire.form-kategori', [
            'unitTefa' => Unit_tefa::all()
        ]);
    }
}
