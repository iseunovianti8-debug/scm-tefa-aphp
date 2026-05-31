<?php

namespace App\Http\Controllers\layouts;

use App\DataTables\BahanBakuDataTable;
use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\Produksi_detail;
use App\Models\Unit_tefa;
use Illuminate\Http\Request;

class PemasokController extends Controller
{
  public function index(BahanBakuDataTable $dataTable, $unit)
  {
    $unit = Unit_tefa::findOrFail($unit);

    $totalBahan = BahanBaku::where('unit_tefa_id', $unit->id)->count();

    $stokTotal = BahanBaku::where('unit_tefa_id', $unit->id)
      ->sum('stok');

    $bahanMenipis = BahanBaku::where('unit_tefa_id', $unit->id)
      ->whereColumn('stok', '<=', 'stok_minimum')
      ->count();

    $nilaiStok = \App\Models\Bahan_masuk::join('bahan_baku', 'bahan_masuk.bahan_baku_id', '=', 'bahan_baku.id')
      ->where('bahan_baku.unit_tefa_id', $unit->id)
      ->selectRaw('SUM(bahan_baku.stok * bahan_masuk.harga_beli) as total')
      ->value('total') ?? 0;

    return $dataTable->with('unit', $unit->id)
      ->render('content.pemasok.pemasok', compact(
        'unit',
        'totalBahan',
        'stokTotal',
        'bahanMenipis',
        'nilaiStok'
      ));
  }

  public function destroy($id)
  {
    $bahanbaku = BahanBaku::findOrFail($id);

    // Hapus semua relasi
    $bahanbaku->bahanKeluar()->delete();
    $bahanbaku->bahan_masuk()->delete();
    Produksi_detail::where('bahan_baku_id', $id)->delete();

    $bahanbaku->delete();

    return redirect()->back()->with('success', 'Bahan Baku berhasil dihapus');
  }
}
