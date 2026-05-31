<?php

namespace App\DataTables;

use App\Models\Categories;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class CategoriesDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Categories> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()

            ->addColumn('tipe_badge', function ($row) {

                if ($row->tipe == 'produk') {
                    return '
            <span class="badge bg-info d-inline-flex align-items-center gap-1">
                <i class="bx bx-box"></i> Produk
            </span>
        ';
                }

                if ($row->tipe == 'bahan') {
                    return '
            <span class="badge bg-warning d-inline-flex align-items-center gap-1">
                <i class="bx bx-package"></i> Bahan
            </span>
        ';
                }

                return '
        <span class="badge bg-secondary">
            -
        </span>
    ';
            })

            ->addColumn('action', function ($row) {

                $deleteUrl = route('category.destroy', $row->id);

                return '
                <div class="d-flex gap-1 justify-content-center">

                    <button 
                        class="btn btn-sm btn-icon btn-warning"
                        title="Edit"
                        onclick="Livewire.find(document.querySelector(\'[wire\\\\:id]\').getAttribute(\'wire:id\')).edit(' . $row->id . ')">
                        
                        <i class="bx bx-edit-alt text-white"></i>
                    </button>

                    <form action="' . $deleteUrl . '"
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

            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? $row->created_at->format('d M Y')
                    : '-';
            })

            ->rawColumns(['action', 'status_badge']);
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<Categories>
     */
    public function query(Categories $model): QueryBuilder
    {
        return $model->newQuery()
            ->join('unit_tefa', 'unit_tefa.id', '=', 'categories.unit_tefa_id')
            ->select(
                'categories.*',
                'unit_tefa.nama_unit as nama_unit_tefa'
            );
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('datatable')
            ->columns($this->getColumns())
            ->minifiedAjax()

            // layout modern seperti Sneat
            // ->dom('<"row mx-2 mb-2"<"col-md-6"l><"col-md-6 text-md-end"Bf>>rt<"row mx-2 mt-2"<"col-md-6"i><"col-md-6 text-md-end"p>>')

            ->responsive(true)
            ->autoWidth(false)
            ->scrollX(true)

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
                ->addClass('text-center'),

            Column::make('nama_unit_tefa')
                ->title('Unit')->addClass('text-center'),

            Column::make('nama_kategori')
                ->title('Kategori')->addClass('text-center'),

            Column::make('tipe')
                ->title('Tipe')->addClass('text-center'),

            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Categories_' . date('YmdHis');
    }
}
