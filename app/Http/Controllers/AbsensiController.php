<?php

namespace App\Http\Controllers;

use App\DataTables\AbsensiDataTable;
use App\Models\Absensi;
use App\Models\Unit_tefa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index(AbsensiDataTable $dataTable)
    {
        return $dataTable->render('content.absensi.absensi');
    }

    public function getData(AbsensiDataTable $dataTable)
    {
        return $dataTable->ajax();
    }

    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();
        return redirect()->back()->with('success', 'Absensi berhasil dihapus');
    }

    public function exportPdf(Request $request)
    {
        $periode = $request->get('periode', 'mingguan');

        if ($periode === 'bulanan') {
            $dari   = Carbon::now()->startOfMonth();
            $sampai = Carbon::now()->endOfMonth();
            $label  = 'Bulan ' . Carbon::now()->translatedFormat('F Y');
        } else {
            $dari   = Carbon::now()->startOfWeek(Carbon::MONDAY);
            $sampai = Carbon::now()->endOfWeek(Carbon::SUNDAY);
            $label  = 'Minggu ' . $dari->format('d M') . ' – ' . $sampai->format('d M Y');
        }

        $unitTefas = Unit_tefa::with([
            'siswas' => function ($q) {
                $q->orderBy('nama');
            },
            'siswas.absensis' => function ($q) use ($dari, $sampai) {
                $q->whereBetween('tanggal', [$dari->toDateString(), $sampai->toDateString()])
                  ->orderBy('tanggal');
            },
        ])->get();

        $tanggals = [];
        $current  = $dari->copy();
        while ($current->lte($sampai)) {
            $tanggals[] = $current->toDateString();
            $current->addDay();
        }

        $pdf = Pdf::loadView('pdf.absensi', compact('unitTefas', 'tanggals', 'label', 'periode'))
            ->setPaper('a4', 'landscape');

        $filename = 'Absensi_' . str_replace(' ', '_', $label) . '.pdf';

        return $pdf->download($filename);
    }
}