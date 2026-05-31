<?php

namespace App\Http\Controllers\layouts;

use App\DataTables\DistribusiDataTable;
use App\DataTables\ProduksiDataTable;
use App\Http\Controllers\Controller;
use App\Models\Distributions;
use App\Models\Produksi;
use App\Models\Produksi_detail;
use App\Models\Unit_tefa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProduksiController extends Controller
{
  public function index(ProduksiDataTable $dataTable, DistribusiDataTable $distribusiDataTable, $unit)
  {
    $unit = Unit_tefa::findOrFail($unit);

    $totalProduksi = Produksi::whereHas('product', fn($q) => $q->where('unit_tefa_id', $unit->id))->count();
    $totalQtyProduksi = Produksi::whereHas('product', fn($q) => $q->where('unit_tefa_id', $unit->id))->sum('qty_produksi');
    $produksiHariIni = Produksi::whereHas('product', fn($q) => $q->where('unit_tefa_id', $unit->id))
      ->whereDate('tanggal_produksi', Carbon::today())->count();
    $totalBahanTerpakai = Produksi_detail::whereHas('produksi.product', fn($q) => $q->where('unit_tefa_id', $unit->id))->sum('qty');

    // Cek apakah request AJAX untuk distribusi
    if (request()->has('distribusi')) {
      return $distribusiDataTable->with('unit', $unit->id)->ajax();
    }

    $distribusiHtml = $distribusiDataTable->with('unit', $unit->id)->html()
      ->table(['class' => 'table table-hover w-100'], true);

    $distribusiScripts = $distribusiDataTable->with('unit', $unit->id)->html()->scripts();

    return $dataTable->with('unit', $unit->id)
      ->render('content.produksi.produksi', compact(
        'unit',
        'totalProduksi',
        'totalQtyProduksi',
        'produksiHariIni',
        'totalBahanTerpakai',
        'distribusiHtml',
        'distribusiScripts',
      ));
  }
  public function destroy($id)
  {
    $produksi = Produksi::findOrFail($id);
    $produksi->delete();

    return response()->json(['message' => 'Data produksi berhasil dihapus.']);
  }

  public function delete($id)
  {
    $distribusi = Distributions::findOrFail($id);
    $distribusi->delete();

    return response()->json(['message' => 'Data distribusi berhasil dihapus.']);
  }
}
