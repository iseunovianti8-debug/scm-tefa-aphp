<?php

namespace App\DataTables;

use App\Models\Laporan_keuangan;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class LaporanKeuanganDataTable extends DataTable
{
    protected ?int $unitTefaId = null;

    public function forUnit(?int $unitTefaId): static
    {
        $this->unitTefaId = $unitTefaId;
        return $this;
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()

            ->addColumn('tipe_badge', function ($row) {
                if ($row->tipe == 'pemasukan') {
                    return '<span class="badge bg-success">Pemasukan</span>';
                }
                if ($row->tipe == 'pengeluaran') {
                    return '<span class="badge bg-danger">Pengeluaran</span>';
                }
                return '<span class="badge bg-secondary">-</span>';
            })

            ->addColumn('unit_nama', function ($row) {
                return $row->unitTefa->nama_unit ?? '-';
            })

            ->editColumn('nominal', function ($row) {
                return 'Rp ' . number_format($row->nominal, 0, ',', '.');
            })

            ->editColumn('tanggal', function ($row) {
                return $row->tanggal ? date('d M Y', strtotime($row->tanggal)) : '-';
            })

            ->rawColumns(['tipe_badge']);
    }

    public function query(Laporan_keuangan $model): QueryBuilder
    {
        $query = $model->newQuery()
            ->with('unitTefa')
            ->select(['id', 'tipe', 'unit_tefa_id', 'keterangan', 'nominal', 'tanggal', 'created_at']);

        if ($this->unitTefaId) {
            $query->where('unit_tefa_id', $this->unitTefaId);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('laporan-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->responsive(true)
            ->autoWidth(false)
            ->scrollX(true)
            ->orderBy(1)
            ->language([
                'search' => '',
                'searchPlaceholder' => 'Search laporan...',
            ])
            ->buttons([
                Button::make('excel')->className('btn btn-success btn-sm'),
                Button::make('csv')->className('btn btn-info btn-sm'),
                Button::make('pdf')->className('btn btn-danger btn-sm'),
                Button::make('print')->className('btn btn-secondary btn-sm'),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('No')
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-center'),

            Column::make('tipe_badge')
                ->title('Tipe')
                ->addClass('text-center'),

            Column::make('unit_nama')
                ->title('Unit Tefa')
                ->addClass('text-center'),

            Column::make('keterangan')
                ->title('Keterangan'),

            Column::make('nominal')
                ->title('Nominal')
                ->addClass('text-center'),

            Column::make('tanggal')
                ->title('Tanggal')
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'LaporanKeuangan_' . date('YmdHis');
    }
}