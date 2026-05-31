<?php

namespace App\DataTables;

use App\Models\Products;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ProductsDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $deleteUrl = route('product.destroy', $row->id);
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
            ->addColumn('foto', function ($row) {
                if ($row->foto) {
                    return '<img src="' . asset('storage/' . $row->foto) . '" width="50" height="50" style="object-fit:cover; border-radius:6px;">';
                }
                return '-';
            })
            ->addColumn('status', function ($row) {
                return $row->status
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-danger">Nonaktif</span>';
            })
            ->rawColumns(['action', 'foto', 'status']);
    }

    public function query(Products $model): QueryBuilder
    {
        return $model->newQuery()
            ->select(
                'products.*',
                'unit_tefa.nama_unit as nama_unit',
                'categories.nama_kategori as nama_kategori',
            )
            ->leftJoin('unit_tefa', 'unit_tefa.id', '=', 'products.unit_tefa_id')
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id');
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('datatable-products')
            ->columns($this->getColumns())
            ->minifiedAjax()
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
            Column::make('nama_produk')
                ->title('Nama Produk'),
            Column::make('nama_kategori')
                ->title('Kategori'),
            Column::make('nama_unit')
                ->title('Unit TeFa'),
            Column::make('harga')
                ->title('Harga'),
            Column::make('stok')
                ->title('Stok')
                ->addClass('text-center'),
            Column::make('foto')
                ->title('Foto')
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-center'),
            Column::make('status')
                ->title('Status')
                ->searchable(false)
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
        return 'Products_' . date('YmdHis');
    }
}
