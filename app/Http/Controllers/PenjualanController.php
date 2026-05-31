<?php

namespace App\Http\Controllers;

use App\DataTables\OrdersDataTable;
use App\DataTables\LaporanKeuanganDataTable;
use App\Models\Order_items;
use App\Models\Orders;
use App\Models\Laporan_keuangan;
use App\Models\Unit_tefa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(OrdersDataTable $dataTable, Request $request, $unit)
    {
        $unitTefa = Unit_tefa::findOrFail($unit);

        $stats = Orders::where('unit_tefa_id', $unit)
            ->selectRaw("
                COUNT(*) as total_order,
                SUM(total) as total_pendapatan,
                SUM(CASE WHEN status = 'pending'  THEN 1 ELSE 0 END) as jml_pending,
                SUM(CASE WHEN status = 'dibayar'  THEN 1 ELSE 0 END) as jml_dibayar,
                SUM(CASE WHEN status = 'dikirim'  THEN 1 ELSE 0 END) as jml_dikirim,
                SUM(CASE WHEN status = 'selesai'  THEN 1 ELSE 0 END) as jml_selesai
            ")->first();

        $totalItemTerjual = Order_items::whereHas(
            'order',
            fn($q) => $q->where('status', 'selesai')->where('unit_tefa_id', $unit)
        )->sum('qty');

        $statusFilter = $request->get('status_filter', 'semua');

        return $dataTable
            ->withUnit($unit)
            ->withStatus($statusFilter)
            ->render('content.penjualan.penjualan', compact(
                'stats',
                'totalItemTerjual',
                'statusFilter',
                'unitTefa',
            ));
    }

    public function generateLaporan(Request $request)
    {
        $request->validate([
            'unit_tefa_id' => 'required|exists:unit_tefa,id',
        ]);

        $unitTefaId = (int) $request->unit_tefa_id;

        DB::beginTransaction();

        try {
            Laporan_keuangan::where('unit_tefa_id', $unitTefaId)->delete();

            $bahanMasuk = DB::table('bahan_masuk')
                ->join('bahan_baku', 'bahan_masuk.bahan_baku_id', '=', 'bahan_baku.id')
                ->where('bahan_masuk.unit_tefa_id', $unitTefaId)
                ->select(
                    'bahan_masuk.id',
                    'bahan_masuk.qty',
                    'bahan_masuk.tanggal_masuk',
                    'bahan_baku.nama_bahan',
                    'bahan_masuk.harga_beli'
                )
                ->get();

            foreach ($bahanMasuk as $item) {
                Laporan_keuangan::create([
                    'tipe'         => 'pengeluaran',
                    'unit_tefa_id' => $unitTefaId,
                    'keterangan'   => 'BM-' . $item->id . ' Pembelian ' . $item->nama_bahan,
                    'nominal'      => $item->qty * $item->harga_beli,
                    'tanggal'      => $item->tanggal_masuk,
                ]);
            }

            $orders = Orders::where('status', 'selesai')
                ->where('unit_tefa_id', $unitTefaId)
                ->get();

            foreach ($orders as $order) {
                Laporan_keuangan::create([
                    'tipe'         => 'pemasukan',
                    'unit_tefa_id' => $unitTefaId,
                    'keterangan'   => 'ORDER-' . $order->id . ' Penjualan Invoice ' . $order->invoice,
                    'nominal'      => $order->total,
                    'tanggal'      => $order->created_at,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil digenerate'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function report(LaporanKeuanganDataTable $dataTable, $unit)
    {
        $unitTefa = Unit_tefa::findOrFail($unit);

        $pemasukan   = Laporan_keuangan::where('unit_tefa_id', $unit)->where('tipe', 'pemasukan')->sum('nominal');
        $pengeluaran = Laporan_keuangan::where('unit_tefa_id', $unit)->where('tipe', 'pengeluaran')->sum('nominal');
        $laba        = $pemasukan > $pengeluaran ? $pemasukan - $pengeluaran : 0;
        $rugi        = $pengeluaran > $pemasukan ? $pengeluaran - $pemasukan : 0;

        $data = [
            'pemasukan'   => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'laba'        => $laba,
            'rugi'        => $rugi,
            'unitTefa'    => $unitTefa,
        ];

        return $dataTable->forUnit($unit)->render('content.report.report', compact('data'));
    }

    public function destroy($id)
    {
        $penjualan = Orders::findOrFail($id);
        $penjualan->delete();

        return redirect()
            ->back()
            ->with('success', 'Penjualan berhasil dihapus');
    }
}