<?php

namespace App\Livewire;

use App\Models\BahanBaku;
use App\Models\Products;
use App\Models\Produksi;
use App\Models\ProduksiDetail;
use App\Models\Unit_tefa;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\On;

class FormProduksi extends Component
{
    public $produksiId;

    public $product_id;
    public $qty_produksi;
    public $tanggal_produksi;

    public $unit;
    public $mode = 'create';

    // Dynamic rows bahan baku
    public $details = [
        ['bahan_baku_id' => '', 'qty' => '']
    ];

    protected function rules()
    {
        return [
            'product_id'       => 'required',
            'qty_produksi'     => 'required|numeric|min:1',
            'tanggal_produksi' => 'required|date',
            'details'          => 'required|array|min:1',
            'details.*.bahan_baku_id' => 'required|exists:bahan_baku,id',
            'details.*.qty'           => 'required|numeric|min:1',
        ];
    }

    protected $messages = [
        'details.*.bahan_baku_id.required' => 'Bahan baku wajib dipilih.',
        'details.*.qty.required'           => 'Qty wajib diisi.',
        'details.*.qty.numeric'            => 'Qty harus angka.',
        'details.*.qty.min'                => 'Qty minimal 1.',
    ];

    public $selectedProduct = null;

    public function mount($unit)
    {
        $this->unit = $unit;
    }

    public function getProductsProperty()
    {
        return Products::where('unit_tefa_id', $this->unit)->get();
    }

    public function getBahanBakuProperty()
    {
        return BahanBaku::where('unit_tefa_id', $this->unit)->get();
    }
    public function updatedProduct_id($value)
    {
        $this->selectedProduct = Products::with(['unit_tefa'])->find($value);
    }

    // Tambah baris detail
    public function addDetail()
    {
        $this->details[] = ['bahan_baku_id' => '', 'qty' => ''];
    }

    // Hapus baris detail
    public function removeDetail($index)
    {
        if (count($this->details) > 1) {
            array_splice($this->details, $index, 1);
            $this->details = array_values($this->details);
        }
    }

    #[On('openProduksiModal')]
    public function openCreate()
    {
        $this->resetInput();
        $this->mode = 'create';
        $this->dispatch('open-modal', id: 'modal-bahan-masuk');
    }

    public function edit($id)
    {
        $data = Produksi::with('produksi_detail')->findOrFail($id);

        $this->fill([
            'produksiId'       => $data->id,
            'product_id'       => $data->product_id,
            'qty_produksi'     => $data->qty_produksi,
            'tanggal_produksi' => $data->tanggal_produksi,
        ]);

        // Load existing details
        $this->details = $data->produksi_detail->map(fn($d) => [
            'bahan_baku_id' => $d->bahan_baku_id,
            'qty'           => $d->qty,
        ])->toArray();

        if (empty($this->details)) {
            $this->details = [['bahan_baku_id' => '', 'qty' => '']];
        }

        $this->mode = 'edit';
        $this->dispatch('open-modal', id: 'modal-bahan-masuk');
    }

    public function save()
    {
        $this->validate();

        $produksi = Produksi::updateOrCreate(
            ['id' => $this->produksiId],
            [
                'product_id'       => $this->product_id,
                'created_by'       => Auth::id(),
                'qty_produksi'     => $this->qty_produksi,
                'tanggal_produksi' => $this->tanggal_produksi,
            ]
        );

        // Hapus detail lama, insert baru
        $produksi->produksi_detail()->delete();
        $produksi->produksi_detail()->createMany($this->details);

        $this->dispatch('produksiUpdated');
        $this->resetInput();
        $this->dispatch('close-modal');

        $this->dispatch('swal', [
            'icon'  => 'success',
            'title' => 'Berhasil!',
            'text'  => 'Data produksi berhasil disimpan'
        ]);
    }

    public function resetInput()
    {
        $this->produksiId      = null;
        $this->product_id      = '';
        $this->qty_produksi    = '';
        $this->tanggal_produksi = '';
        $this->details         = [['bahan_baku_id' => '', 'qty' => '']];
    }

    public function render()
    {
        return view('livewire.form-produksi', [
            'unitData' => Unit_tefa::find($this->unit),
        ]);
    }
}
