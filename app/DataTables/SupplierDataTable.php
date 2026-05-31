<?php

namespace App\DataTables;

use App\Models\Suppliers;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class SupplierDataTable extends DataTable
{
    /**
     * Build DataTable
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return datatables()
            ->eloquent($query)
            ->addIndexColumn()

            ->addColumn('status_badge', function ($row) {

                if ($row->status == 'Active') {
                    return '
            <span class="badge bg-success d-inline-flex align-items-center gap-1">
                <i class="bx bx-check-circle"></i> Active
            </span>
        ';
                }

                if ($row->status == 'Inactive') {
                    return '
            <span class="badge bg-danger d-inline-flex align-items-center gap-1">
                <i class="bx bx-x-circle"></i> Inactive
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

                $deleteUrl = route('supplier.destroy', $row->id);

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
     * Query source
     */
    public function query(Suppliers $model): QueryBuilder
    {
        return $model->newQuery()
            ->select([
                'id',
                'nama_supplier',
                'alamat',
                'no_hp',
                'email',
                'status',
            ]);
    }

    /**
     * HTML Builder
     */

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('datatable')
            ->columns($this->getColumns())
            ->ajax(secure_url(request()->url()))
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
     * Columns
     */
    public function getColumns(): array
    {
        return [

            Column::computed('DT_RowIndex')
                ->title('No')
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-center'),

            Column::make('nama_supplier')
                ->title('Nama Supplier')->addClass('text-center'),

            Column::make('alamat')
                ->title('Alamat')->addClass('text-center'),

            Column::make('no_hp')
                ->title('No HP')->addClass('text-center'),

            Column::make('email')
                ->title('Email')->addClass('text-center'),

            Column::make('status_badge')
                ->title('Status')->addClass('text-center'),

            Column::computed('action')
                ->title('Action')
                ->exportable(false)
                ->printable(false)
                ->width(150)
                ->addClass('text-center'),
        ];
    }

    /**
     * Export filename
     */
    protected function filename(): string
    {
        return 'Suppliers_' . date('YmdHis');
    }
}
