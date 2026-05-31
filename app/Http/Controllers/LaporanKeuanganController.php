<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Orders;
use App\Models\Laporan_keuangan;
use App\Models\Unit_tefa;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $unitTefaId = $request->unit_tefa_id;
        $bulan      = $request->bulan ?? date('m');
        $tahun      = $request->tahun ?? date('Y');

        $unitTefas = Unit_tefa::all();

        $query = Laporan_keuangan::query()
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        if ($unitTefaId) {
            $query->where('unit_tefa_id', $unitTefaId);
        }

        $laporans = $query->with('unit_tefa')->orderByDesc('tanggal')->get();

        // Ambil detail produk untuk setiap transaksi pemasukan
        $laporans = $laporans->map(function ($item) {
            if ($item->tipe === 'pemasukan') {
                // Ambil order_id dari keterangan (format: "ORDER-{id} ...")
                preg_match('/ORDER-(\d+)/', $item->keterangan, $matches);
                if (!empty($matches[1])) {
                    $orderId = $matches[1];
                    $item->detail_items = DB::table('order_items')
                        ->join('products', 'order_items.product_id', '=', 'products.id')
                        ->where('order_items.order_id', $orderId)
                        ->select('products.nama_produk', 'order_items.qty', 'order_items.harga')
                        ->get();
                }
            } elseif ($item->tipe === 'pengeluaran') {
                // Ambil bahan_masuk_id dari keterangan (format: "BM-{id} ...")
                preg_match('/BM-(\d+)/', $item->keterangan, $matches);
                if (!empty($matches[1])) {
                    $bahanMasukId = $matches[1];
                    $item->detail_items = DB::table('bahan_masuk')
                        ->join('bahan_baku', 'bahan_masuk.bahan_baku_id', '=', 'bahan_baku.id')
                        ->where('bahan_masuk.id', $bahanMasukId)
                        ->select('bahan_baku.nama_bahan', 'bahan_masuk.qty', 'bahan_baku.satuan', 'bahan_masuk.harga_beli')
                        ->get();
                }
            }
            return $item;
        });

        $totalPemasukan   = $laporans->where('tipe', 'pemasukan')->sum('nominal');
        $totalPengeluaran = $laporans->where('tipe', 'pengeluaran')->sum('nominal');
        $laba             = $totalPemasukan > $totalPengeluaran ? $totalPemasukan - $totalPengeluaran : 0;
        $rugi             = $totalPengeluaran > $totalPemasukan ? $totalPengeluaran - $totalPemasukan : 0;

        $ringkasanQuery = Laporan_keuangan::query()
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        if ($unitTefaId) {
            $ringkasanQuery->where('unit_tefa_id', $unitTefaId);
        }

        $ringkasanPerUnit = $ringkasanQuery
            ->select(
                'unit_tefa_id',
                DB::raw("SUM(CASE WHEN tipe = 'pemasukan' THEN nominal ELSE 0 END) as total_pemasukan"),
                DB::raw("SUM(CASE WHEN tipe = 'pengeluaran' THEN nominal ELSE 0 END) as total_pengeluaran")
            )
            ->groupBy('unit_tefa_id')
            ->with('unit_tefa')
            ->get();

        return view('laporan.index', compact(
            'laporans',
            'totalPemasukan',
            'totalPengeluaran',
            'laba',
            'rugi',
            'ringkasanPerUnit',
            'unitTefas',
            'bulan',
            'tahun',
            'unitTefaId'
        ));
    }

    public function generate(Request $request)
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
                ->where('bahan_baku.unit_tefa_id', $unitTefaId)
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

            return redirect()->back()->with('success', 'Laporan berhasil digenerate!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal generate laporan: ' . $e->getMessage());
        }
    }

    /**
     * Export PDF Laporan Keuangan
     * periode: mingguan | bulanan | tahunan
     */
    public function exportPdf(Request $request)
    {
        $request->validate([
            'periode'      => 'required|in:mingguan,bulanan,tahunan',
            'unit_tefa_id' => 'nullable|exists:unit_tefa,id',
            'bulan'        => 'nullable|integer|min:1|max:12',
            'tahun'        => 'nullable|integer',
            'minggu'       => 'nullable|integer|min:1|max:5',
        ]);

        $periode    = $request->periode;
        $unitTefaId = $request->unit_tefa_id;
        $bulan      = $request->bulan ?? date('m');
        $tahun      = $request->tahun ?? date('Y');
        $minggu     = $request->minggu ?? 1;

        $unitTefas = Unit_tefa::all();
        $unitTefa  = $unitTefaId ? Unit_tefa::find($unitTefaId) : null;

        $query = Laporan_keuangan::query()->whereYear('tanggal', $tahun);

        // --- Filter periode ---
        if ($periode === 'mingguan') {
            // Minggu ke-N: tgl 1-7, 8-14, 15-21, 22-28, 29-akhir bulan
            $startDay = (($minggu - 1) * 7) + 1;
            $endDay   = $startDay + 6;

            $lastDayOfMonth = Carbon::create($tahun, $bulan, 1)->endOfMonth()->day;
            $endDay = min($endDay, $lastDayOfMonth);

            $startDate = Carbon::create($tahun, $bulan, $startDay)->startOfDay();
            $endDate   = Carbon::create($tahun, $bulan, $endDay)->endOfDay();

            $query->whereBetween('tanggal', [
                $startDate->format('Y-m-d'),
                $endDate->format('Y-m-d'),
            ]);

            $periodeLabel = 'Minggu ke-' . $minggu . ' ' . Carbon::create($tahun, $bulan)->translatedFormat('F Y');
        } elseif ($periode === 'bulanan') {
            $query->whereMonth('tanggal', $bulan);
            $periodeLabel = Carbon::create($tahun, $bulan)->translatedFormat('F Y');
        } else {
            // tahunan — ambil semua bulan tahun ini
            $periodeLabel = 'Tahun ' . $tahun;
        }

        if ($unitTefaId) {
            $query->where('unit_tefa_id', $unitTefaId);
        }

        $laporans = $query->with('unit_tefa')->orderBy('tanggal')->get();

        // Tambahkan detail item
        $laporans = $laporans->map(function ($item) {
            if ($item->tipe === 'pemasukan') {
                preg_match('/ORDER-(\d+)/', $item->keterangan, $matches);
                if (!empty($matches[1])) {
                    $item->detail_items = DB::table('order_items')
                        ->join('products', 'order_items.product_id', '=', 'products.id')
                        ->where('order_items.order_id', $matches[1])
                        ->select('products.nama_produk', 'order_items.qty', 'order_items.harga')
                        ->get();
                }
            } elseif ($item->tipe === 'pengeluaran') {
                preg_match('/BM-(\d+)/', $item->keterangan, $matches);
                if (!empty($matches[1])) {
                    $item->detail_items = DB::table('bahan_masuk')
                        ->join('bahan_baku', 'bahan_masuk.bahan_baku_id', '=', 'bahan_baku.id')
                        ->where('bahan_masuk.id', $matches[1])
                        ->select('bahan_baku.nama_bahan', 'bahan_masuk.qty', 'bahan_baku.satuan', 'bahan_masuk.harga_beli')
                        ->get();
                }
            }
            return $item;
        });

        // Ringkasan per unit
        $ringkasanPerUnit = $laporans->groupBy('unit_tefa_id')->map(function ($items) {
            return [
                'unit_tefa'         => $items->first()->unit_tefa,
                'total_pemasukan'   => $items->where('tipe', 'pemasukan')->sum('nominal'),
                'total_pengeluaran' => $items->where('tipe', 'pengeluaran')->sum('nominal'),
            ];
        });

        $totalPemasukan   = $laporans->where('tipe', 'pemasukan')->sum('nominal');
        $totalPengeluaran = $laporans->where('tipe', 'pengeluaran')->sum('nominal');
        $laba             = $totalPemasukan > $totalPengeluaran ? $totalPemasukan - $totalPengeluaran : 0;
        $rugi             = $totalPengeluaran > $totalPemasukan ? $totalPengeluaran - $totalPemasukan : 0;

        // Ringkasan bulanan (untuk laporan tahunan)
        $ringkasanBulanan = null;
        if ($periode === 'tahunan') {
            $ringkasanBulanan = collect(range(1, 12))->map(function ($b) use ($tahun, $unitTefaId) {
                $q = Laporan_keuangan::whereYear('tanggal', $tahun)->whereMonth('tanggal', $b);
                if ($unitTefaId) $q->where('unit_tefa_id', $unitTefaId);
                $data = $q->get();
                return [
                    'bulan'             => Carbon::create($tahun, $b)->translatedFormat('F'),
                    'total_pemasukan'   => $data->where('tipe', 'pemasukan')->sum('nominal'),
                    'total_pengeluaran' => $data->where('tipe', 'pengeluaran')->sum('nominal'),
                ];
            });
        }

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'laporans',
            'ringkasanPerUnit',
            'ringkasanBulanan',
            'totalPemasukan',
            'totalPengeluaran',
            'laba',
            'rugi',
            'periodeLabel',
            'periode',
            'unitTefa',
            'tahun'
        ))->setPaper('a4', 'landscape');

        $filename = 'laporan-keuangan-' . $periode . '-' . str_replace(' ', '-', strtolower($periodeLabel)) . '.pdf';

        return $pdf->download($filename);
    }
}