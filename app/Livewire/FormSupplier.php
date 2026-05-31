<?php

namespace App\Livewire;

use App\Models\Suppliers;
use Livewire\Component;
use Livewire\Attributes\On;

class FormSupplier extends Component
{
    public $supplierId;
    public $nama_supplier, $alamat, $no_hp, $email, $status = 'Active'; // ✅ FIX: 'active' → 'Active'
    public $isOpen = false;
    public $mode = 'create';

    protected $rules = [
        'nama_supplier' => 'required|min:3',
        'alamat' => 'nullable|string',
        'no_hp' => 'nullable|string',
        'email' => 'nullable|email',
        'status' => 'required|in:Active,Inactive',
    ];

    // 🔥 LIVEWIRE V3 EVENT LISTENER (WAJIB BEGINI)
    #[On('openSupplierModal')]
    public function openCreate()
    {
        $this->resetInput();
        $this->mode = 'create';
        $this->isOpen = true;
    }

    public function edit($id)
    {
        $supplier = Suppliers::findOrFail($id);

        $this->fill([
            'supplierId' => $supplier->id,
            'nama_supplier' => $supplier->nama_supplier,
            'alamat' => $supplier->alamat,
            'no_hp' => $supplier->no_hp,
            'email' => $supplier->email,
            'status' => $supplier->status,
        ]);

        $this->mode = 'edit';

        $this->dispatch('open-modal', id: 'modal-supplier');
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    public function resetInput()
    {
        $this->supplierId = null;
        $this->nama_supplier = '';
        $this->alamat = '';
        $this->no_hp = '';
        $this->email = '';
        $this->status = 'Active'; // ✅ FIX: 'active' → 'Active'
    }

    public function save()
    {
        $this->validate();

        Suppliers::updateOrCreate(
            ['id' => $this->supplierId],
            [
                'nama_supplier' => $this->nama_supplier,
                'alamat' => $this->alamat,
                'no_hp' => $this->no_hp,
                'email' => $this->email,
                'status' => $this->status,
            ]
        );

        $this->dispatch('supplierAdded');

        // 🔥 reset form
        $this->resetInput();

        // 🔥 close modal via JS event
        $this->dispatch('close-modal');

        $this->dispatch('swal', [
            'icon' => 'success',
            'title' => 'Berhasil!',
            'text' => 'Supplier berhasil disimpan'
        ]);
    }

    public function render()
    {
        return view('livewire.form-supplier');
    }
}