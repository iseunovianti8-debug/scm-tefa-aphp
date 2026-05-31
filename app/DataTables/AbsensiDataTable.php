<?php

namespace App\DataTables;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class AbsensiDataTable extends DataTable
{
    public string $tanggal;
    public ?string $filterStatus;
    public ?string $filterUnit;

    public function __construct()
    {
        $this->tanggal      = request('tanggal', date('Y-m-d'));
        $this->filterStatus = request('filter_status');
        $this->filterUnit   = request('filter_unit');
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $tanggal = $this->tanggal;

        return datatables()
            ->eloquent($query)
            ->addIndexColumn()

            ->addColumn('unit_tefa', function ($row) {
                return $row->unitTefa?->nama_unit ?? '-';
            })

            ->addColumn('status_badge', function ($row) use ($tanggal) {
                $absensi = $row->absensis->where('tanggal', $tanggal)->first();
                return match ($absensi?->status) {
                    'hadir' => '<span class="badge bg-success d-inline-flex align-items-center gap-1"><i class="bx bx-check-circle"></i> Hadir</span>',
                    'izin'  => '<span class="badge bg-warning d-inline-flex align-items-center gap-1"><i class="bx bx-error-circle"></i> Izin</span>',
                    'sakit' => '<span class="badge bg-info d-inline-flex align-items-center gap-1"><i class="bx bx-plus-medical"></i> Sakit</span>',
                    'alpha' => '<span class="badge bg-danger d-inline-flex align-items-center gap-1"><i class="bx bx-x-circle"></i> Alpha</span>',
                    default => '<span class="badge bg-secondary">Belum Absen</span>',
                };
            })

            ->addColumn('jam_masuk', function ($row) use ($tanggal) {
                return $row->absensis->where('tanggal', $tanggal)->first()?->jam_masuk ?? '-';
            })

            ->addColumn('jam_keluar', function ($row) use ($tanggal) {
                return $row->absensis->where('tanggal', $tanggal)->first()?->jam_keluar ?? '-';
            })

            ->addColumn('action', function ($row) use ($tanggal) {
                return '
                    <div class="d-flex gap-1 justify-content-center">
                        <button
                            class="btn btn-sm btn-icon btn-warning"
                            title="Isi/Edit Absensi"
                            onclick="Livewire.find(document.querySelector(\'[wire\\\\:id]\').getAttribute(\'wire:id\')).editSiswa(' . $row->id . ', \'' . $tanggal . '\')">
                            <i class="bx bx-edit-alt text-white"></i>
                        </button>
                    </div>
                ';
            })

            ->rawColumns(['action', 'status_badge']);
    }

    public function query(Siswa $model): QueryBuilder
    {
        $tanggal      = $this->tanggal;
        $filterStatus = $this->filterStatus;
        $filterUnit   = $this->filterUnit;

        return $model->newQuery()
            ->with([
                'unitTefa',
                'absensis' => fn($q) => $q->where('tanggal', $tanggal),
            ])
            ->select('siswas.*')

            // ✅ Filter unit tefa
            ->when($filterUnit, fn($q) => $q->where('unit_tefa_id', $filterUnit))

            // ✅ Filter status absensi
            ->when($filterStatus, function ($q) use ($tanggal, $filterStatus) {
                if ($filterStatus === 'belum') {
                    // Belum absen = tidak ada record absensi di tanggal ini
                    $q->whereDoesntHave('absensis', fn($a) => $a->where('tanggal', $tanggal));
                } else {
                    $q->whereHas('absensis', fn($a) => $a->where('tanggal', $tanggal)->where('status', $filterStatus));
                }
            });
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('datatable')
            ->columns($this->getColumns())
            ->ajax([
                'url'  => route('absensi.data'),
                'data' => 'function(d){
                    d.tanggal       = $("#filter-tanggal").val();
                    d.filter_status = $("#filter-status").val();
                    d.filter_unit   = $("#filter-unit").val();
                }',
            ])
            ->responsive(true)
            ->autoWidth(false)
            ->scrollX(true)
            ->language([
                'search'            => '',
                'searchPlaceholder' => 'Search data...',
            ])
            ->buttons([
                Button::make('excel')->className('btn btn-success btn-sm'),
                Button::make('csv')->className('btn btn-info btn-sm'),
                Button::make('print')->className('btn btn-secondary btn-sm'),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('No')->searchable(false)->orderable(false)->addClass('text-center'),
            Column::make('nama')->title('Nama Siswa')->addClass('text-center'),
            Column::make('kelas')->title('Kelas')->addClass('text-center'),
            Column::make('unit_tefa')->title('Unit Tefa')->addClass('text-center'),
            Column::make('status_badge')->title('Status')->addClass('text-center'),
            Column::make('jam_masuk')->title('Jam Masuk')->addClass('text-center'),
            Column::make('jam_keluar')->title('Jam Keluar')->addClass('text-center'),
            Column::computed('action')
                ->title('Action')->exportable(false)->printable(false)->width(80)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Absensi_' . date('YmdHis');
    }
}