<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unit_tefa;
use App\Models\BahanBaku;
use App\Models\Orders;
use App\Models\Products;
use App\Models\Laporan_keuangan;

class Analytics extends Controller
{
    public function index(Request $request)
    {
        $unitId = $request->get('unit');
        $units  = Unit_tefa::all();
        $unit   = $unitId ? Unit_tefa::find($unitId) : $units->first();
        $unitId = $unit?->id;

        // Total produk milik unit ini
        $totalProduk = Products::where('unit_tefa_id', $unitId)->count();

        // Total stok bahan baku milik unit ini
        $totalStokBahan = BahanBaku::where('unit_tefa_id', $unitId)->sum('stok');

        // Total semua order milik unit ini (semua status)
        $totalOrder = Orders::where('unit_tefa_id', $unitId)->count();

        // ✅ Total penjualan dari laporan_keuangan
        // Konsisten dengan laporan keuangan (hanya order yang sudah selesai)
        $totalPenjualan = Laporan_keuangan::where('unit_tefa_id', $unitId)
            ->where('tipe', 'pemasukan')
            ->sum('nominal');

        return view('content.dashboard.dashboards-analytics', compact(
            'units',
            'unit',
            'totalProduk',
            'totalStokBahan',
            'totalOrder',
            'totalPenjualan'
        ));
    }
}