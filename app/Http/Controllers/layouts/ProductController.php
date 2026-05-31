<?php

namespace App\Http\Controllers\layouts;

use App\Http\Controllers\Controller;

use App\DataTables\ProductsDataTable;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(ProductsDataTable $dataTable)
    {
        $totalProducts  = Products::count();
        $totalAktif     = Products::where('status', 1)->count();
        $totalNonaktif  = Products::where('status', 0)->count();
        $totalStok      = Products::sum('stok');

        return $dataTable->render('content.product.product', compact(
            'totalProducts',
            'totalAktif',
            'totalNonaktif',
            'totalStok',
        ));
    }

    public function destroy($id)
    {
        $product = Products::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus.']);
    }
}
