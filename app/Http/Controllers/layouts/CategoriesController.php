<?php

namespace App\Http\Controllers\layouts;

use App\DataTables\CategoriesDataTable;
use App\Http\Controllers\Controller;
use App\Models\Categories;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
  public function index(CategoriesDataTable $dataTable)
  {

    // Total kategori per Unit TeFa
    $kategoriPerTefa = Categories::join('unit_tefa', 'unit_tefa.id', '=', 'categories.unit_tefa_id')
      ->selectRaw('unit_tefa.id as unit_tefa, COUNT(categories.id) as total')
      ->groupBy('unit_tefa.id')
      ->get();

    // Total tipe kategori
    $totalProduk = Categories::where('tipe', 'produk')->count();

    $totalBahan = Categories::where('tipe', 'bahan')->count();

    return $dataTable->render('content.categories.categories', compact(
      'kategoriPerTefa',
      'totalProduk',
      'totalBahan'
    ));
  }

  public function destroy($id)
  {
    $category = Categories::findOrFail($id);
    $category->delete();

    return redirect()
      ->back()
      ->with('success', 'Kategori berhasil dihapus');
  }
}
