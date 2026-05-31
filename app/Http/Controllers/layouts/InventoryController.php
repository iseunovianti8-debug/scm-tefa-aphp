<?php

namespace App\Http\Controllers\layouts;

use App\DataTables\BahanKeluarDataTable;
use App\DataTables\InventoryDataTable;
use App\Http\Controllers\Controller;
use App\Models\Bahan_keluar;
use App\Models\Bahan_masuk;
use App\Models\BahanBaku;
use App\Models\Unit_tefa;

class InventoryController extends Controller
{
    public function index($unit, InventoryDataTable $dataTable, BahanKeluarDataTable $bahanKeluarDataTable)
    {
        $unitModel = Unit_tefa::findOrFail($unit);

        // ID bahan baku milik unit ini
        $bahanBakuIds = BahanBaku::where('unit_tefa_id', $unit)->pluck('id');

        // Statistik Bahan Masuk
        $totalBahanMasuk      = Bahan_masuk::whereIn('bahan_baku_id', $bahanBakuIds)->count();
        $qtyBahanMasukTotal   = Bahan_masuk::whereIn('bahan_baku_id', $bahanBakuIds)->sum('qty');
        $bahanDatang          = Bahan_masuk::whereIn('bahan_baku_id', $bahanBakuIds)->where('status', 'datang')->count(); // ✅ fix: 'diterima' -> 'datang'
        $bahanPending         = Bahan_masuk::whereIn('bahan_baku_id', $bahanBakuIds)->where('status', 'pending')->count();

        // Statistik Stok
        $stokTotal            = BahanBaku::where('unit_tefa_id', $unit)->sum('stok');

        // Statistik Bahan Keluar
        $totalBarangKeluar    = Bahan_keluar::whereIn('bahan_baku_id', $bahanBakuIds)->count();
        $qtyBarangKeluarTotal = Bahan_keluar::whereIn('bahan_baku_id', $bahanBakuIds)->sum('qty');

        // Stok Net
        $stokNet = $qtyBahanMasukTotal - $qtyBarangKeluarTotal;

        // Handle AJAX dari DataTables
        if (request()->ajax()) {
            $type = request('datatable_type');

            if ($type === 'keluar') {
                return $bahanKeluarDataTable->dataTable(
                    $bahanKeluarDataTable->query(new Bahan_keluar)
                )->toJson();
            }

            return $dataTable->dataTable(
                $dataTable->query(new Bahan_masuk)
            )->toJson();
        }

        // Kirim semua variabel ke blade
        return $dataTable->render('content.inventory.inventory', [
            'unit'                 => $unitModel,
            'bahanKeluarDataTable' => $bahanKeluarDataTable,
            'totalBahanMasuk'      => $totalBahanMasuk,
            'qtyBahanMasukTotal'   => $qtyBahanMasukTotal,
            'bahanDatang'          => $bahanDatang,
            'bahanPending'         => $bahanPending,
            'stokTotal'            => $stokTotal,
            'totalBarangKeluar'    => $totalBarangKeluar,
            'qtyBarangKeluarTotal' => $qtyBarangKeluarTotal,
            'stokNet'              => $stokNet,
        ]);
    }

    public function destroy($id)
    {
        $bahanMasuk = Bahan_masuk::findOrFail($id);

        // Kembalikan stok ketika bahan masuk dihapus
        $bahan = BahanBaku::find($bahanMasuk->bahan_baku_id);
        if ($bahan) {
            $bahan->decrement('stok', $bahanMasuk->qty);
        }

        $bahanMasuk->delete();

        return redirect()->back()->with('success', 'Data bahan masuk berhasil dihapus.');
    }
}