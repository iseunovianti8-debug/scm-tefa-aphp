<?php

namespace App\DataTables;

use App\Models\Distributions;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DistribusiDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $deleteUrl = route('distribusi.destroy', $row->id);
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

    public function query(Distributions $model): QueryBuilder
    {
        $unitId = request()->route('unit');

        return $model->newQuery()
            ->select(
                'distributions.*',
                'products.nama_produk as nama_product',
            )
            ->leftJoin('products', 'products.id', '=', 'distributions.product_id')
            ->leftJoin('unit_tefa', 'unit_tefa.id', '=', 'products.unit_tefa_id')
            ->when($unitId, function ($q) use ($unitId) {
                $q->where('products.unit_tefa_id', $unitId);
            });
    }

    public function html(): HtmlBuilder
    {
        $unitId = request()->route('unit');

        return $this->builder()
            ->setTableId('datatable-distribusi')
            ->columns($this->getColumns())
            ->minifiedAjax(route('produksi', ['unit' => $unitId, 'distribusi' => 1]))
            ->responsive(true)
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

    public function getColumns(): array
    {
        return [
            Column::computed('DT_RowIndex')
                ->title('No')
                ->searchable(false)
                ->orderable(false)
                ->width(50)
                ->addClass('text-center'),
            Column::make('nama_product')
                ->title('Product')
                ->addClass('text-center'),
            Column::make('qty')
                ->title('Qty')
                ->addClass('text-center'),
            Column::make('tujuan')
                ->title('Tujuan')
                ->addClass('text-center'),
            Column::make('tanggal_distribusi')
                ->title('Tanggal')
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
        return 'Distribusi_' . date('YmdHis');
    }
}
