<?php

namespace App\DataTables;

use App\Models\BahanBaku;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class BahanBakuDataTable extends DataTable
{
    protected string $exportClass = \Maatwebsite\Excel\Excel::class;

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('stok', function ($row) {
                $class   = $row->stok <= $row->stok_minimum ? 'text-danger fw-bold' : '';
                $warning = $row->stok <= $row->stok_minimum
                    ? ' <i class="bx bx-error-circle text-danger" title="Stok menipis!"></i>'
                    : '';

                // ✅ Ubah 0 jadi 2 untuk tampilkan desimal
                return '<span class="' . $class . '">' . number_format($row->stok, 2, ',', '.') . '</span>' . $warning;
            })

            ->addColumn('action', function ($row) {
                $deleteUrl = route('pemasok.destroy', $row->id);

                return '
                    <div class="d-flex gap-1 justify-content-center">

                        <button
                            class="btn btn-sm btn-icon btn-warning"
                            title="Edit"
                            onclick="Livewire.find(document.querySelector(\'[wire\\\\:id]\').getAttribute(\'wire:id\')).edit(' . $row->id . ')">
                            <i class="bx bx-edit-alt text-white"></i>
                        </button>

                        <form
                            action="' . $deleteUrl . '"
                            method="POST"
                            onsubmit="return confirm(\'Yakin hapus data ini?\')">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button
                                type="submit"
                                class="btn btn-sm btn-icon btn-danger"
                                title="Hapus">
                                <i class="bx bx-trash text-white"></i>
                            </button>
                        </form>

                    </div>
                ';
            })

            ->rawColumns(['stok', 'action']);
    }

    public function query(BahanBaku $model): QueryBuilder
    {
        $unitId = request()->route('unit');

        return $model->newQuery()
            ->select(
                'bahan_baku.*',
                'unit_tefa.nama_unit',
                'categories.nama_kategori'
            )
            ->leftJoin('unit_tefa', 'unit_tefa.id', '=', 'bahan_baku.unit_tefa_id')
            ->leftJoin('categories', 'categories.id', '=', 'bahan_baku.category_id')
            ->when($unitId, function ($q) use ($unitId) {
                $q->where('bahan_baku.unit_tefa_id', $unitId);
            });
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('datatable')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->responsive(true)
            ->autoWidth(false)
            ->scrollX(true)
            ->orderBy(1)
            ->dom('<"d-flex justify-content-between align-items-center mb-3"Bf>rt<"d-flex justify-content-between"ip>')
            ->language([
                'search'            => '',
                'searchPlaceholder' => 'Search data...',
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
                ->width(50)
                ->addClass('text-center'),

            Column::make('nama_bahan')
                ->title('Nama Bahan'),

            Column::make('kode_bahan')
                ->title('Kode Bahan')
                ->addClass('text-center'),

            Column::make('nama_unit')
                ->title('Unit TeFa'),

            Column::make('nama_kategori')
                ->title('Kategori'),

            Column::make('satuan')
                ->title('Satuan')
                ->addClass('text-center'),

            Column::make('stok')
                ->title('Stok')
                ->addClass('text-center'),

            Column::make('stok_minimum')
                ->title('Stok Min')
                ->addClass('text-center'),

            Column::computed('action')
                ->title('Aksi')
                ->exportable(false)
                ->printable(false)
                ->searchable(false)
                ->orderable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'BahanBaku_' . date('YmdHis');
    }
}