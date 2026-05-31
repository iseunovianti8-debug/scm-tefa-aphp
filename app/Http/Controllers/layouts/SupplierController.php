<?php

namespace App\Http\Controllers\layouts;

use App\DataTables\SupplierDataTable;
use App\Http\Controllers\Controller;
use App\Models\Suppliers;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
  public function index(SupplierDataTable $dataTable)
  {
    $totalSupplier = Suppliers::count();
    $activeSupplier = Suppliers::where('status', 'active')->count();
    $inactiveSupplier = Suppliers::where('status', 'inactive')->count();

    $newSupplier = Suppliers::where('created_at', '>=', now()->subDays(30))->count();

    return $dataTable->render('content.supplier.supplier', compact(
      'totalSupplier',
      'activeSupplier',
      'inactiveSupplier',
      'newSupplier'
    ));
  }

  public function destroy($id)
  {
    $supplier = Suppliers::findOrFail($id);
    $supplier->delete();

    return redirect()
      ->back()
      ->with('success', 'Supplier berhasil dihapus');
  }
}
