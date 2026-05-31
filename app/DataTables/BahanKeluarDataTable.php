<?php

namespace App\DataTables;

use App\Models\Bahan_keluar;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class BahanKeluarDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Bahan_keluar> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->addColumn('action', function ($row) {

                $deleteUrl = route('bahan-keluar.destroy', $row->id);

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

            ->rawColumns(['action']);
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Bahan_keluar>
     */
    public function query(Bahan_keluar $model): QueryBuilder
    {
        $unitId = request()->route('unit');

        return $model->newQuery()
            ->select(
                'bahan_keluar.*',
                'categories.nama_kategori',
                'bahan_baku.nama_bahan'
            )
            ->leftJoin('bahan_baku', 'bahan_baku.id', '=', 'bahan_keluar.bahan_baku_id')
            ->leftJoin('unit_tefa', 'unit_tefa.id', '=', 'bahan_baku.unit_tefa_id')
            ->leftJoin('categories', 'categories.id', '=', 'bahan_baku.category_id')
            ->when($unitId, function ($q) use ($unitId) {
                $q->where('bahan_baku.unit_tefa_id', $unitId);
            });
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('bahan-keluar-table')
            ->columns($this->getColumns())
            ->ajax([
                'url'  => url()->current(),
                'data' => 'function(d){ d.datatable_type = "keluar"; }',  // ✅
            ])->responsive(true)
            ->autoWidth(false)
            ->scrollX(true)
            ->orderBy(1)

            ->language([
                'search' => '',
                'searchPlaceholder' => 'Search data...',
            ])

            ->buttons([
                Button::make('excel')->className('btn btn-success btn-sm'),
                Button::make('csv')->className('btn btn-info btn-sm'),
                Button::make('pdf')->className('btn btn-danger btn-sm'),
                Button::make('print')->className('btn btn-secondary btn-sm'),
            ]);
    }

    /**
     * Get the dataTable columns definition.
     */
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

            Column::make('nama_kategori')
                ->title('Kategori'),

            Column::make('qty')
                ->title('Qty')
                ->addClass('text-center'),

            Column::make('tanggal_keluar')
                ->title('Tanggal Keluar')
                ->addClass('text-center'),

            Column::make('keterangan')
                ->title('Keterangan')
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

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'BahanKeluar_' . date('YmdHis');
    }
}
