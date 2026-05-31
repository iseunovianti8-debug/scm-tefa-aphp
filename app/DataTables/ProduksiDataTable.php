<?php

namespace App\DataTables;

use App\Models\Produksi;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class ProduksiDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<Produksi> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            // dataTable() - ganti editColumn 'dibuat'
            ->editColumn('nama_pembuat', function ($row) {
                return $row->nama_pembuat ?? '-';
            })

            ->editColumn('list_bahan_baku', function ($row) {
                if (!$row->list_bahan_baku) return '-';

                // Format: "NamaBahan (qty satuan)" per baris
                $items = explode('||', $row->list_bahan_baku);
                $html = '<ul class="mb-0 ps-3 text-start">';
                foreach ($items as $item) {
                    [$nama, $qty, $satuan] = explode('|', $item);
                    $html .= "<li>{$nama}: <strong>{$qty} {$satuan}</strong></li>";
                }
                $html .= '</ul>';
                return $html;
            })

            ->addColumn('action', function ($row) {
                $deleteUrl = route('produksi.destroy', $row->id);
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

            ->rawColumns(['action', 'list_bahan_baku']); // ← tambah list_bahan_baku
    }

    public function query(Produksi $model): QueryBuilder
    {
        $unitId = request()->route('unit');
        return $model->newQuery()
            ->select(
                'produksi.*',
                'products.nama_produk as nama_product',
                'users.name as nama_pembuat', // ← tambah ini
                DB::raw('GROUP_CONCAT(
                bahan_baku.nama_bahan, "|", 
                produksi_details.qty, "|",
                bahan_baku.satuan
                ORDER BY bahan_baku.nama_bahan 
                SEPARATOR "||"
            ) as list_bahan_baku'),
            )
            ->leftJoin('products', 'products.id', '=', 'produksi.product_id')
            ->leftJoin('unit_tefa', 'unit_tefa.id', '=', 'products.unit_tefa_id')
            ->leftJoin('produksi_details', 'produksi_details.produksi_id', '=', 'produksi.id')
            ->leftJoin('bahan_baku', 'bahan_baku.id', '=', 'produksi_details.bahan_baku_id')
            ->leftJoin('users', 'users.id', '=', 'produksi.created_by') // ← tambah ini
            ->groupBy('produksi.id')
            ->when($unitId, function ($q) use ($unitId) {
                $q->where('products.unit_tefa_id', $unitId);
            });
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        $unitId = request()->route('unit'); // ambil dari route

        return $this->builder()
            ->setTableId('datatable')
            ->columns($this->getColumns())
            ->minifiedAjax(route('produksi', ['unit' => $unitId])) // ← pass route dengan unit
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
            Column::make('nama_product')
                ->title('Product')
                ->addClass('text-center'),
            Column::make('list_bahan_baku')
                ->title('Bahan Baku')
                ->searchable(false)
                ->orderable(false),          // ← hapus text-center biar list rapi
            // getColumns() - ganti Column::make('dibuat')
            Column::make('nama_pembuat')
                ->title('Dibuat oleh')
                ->addClass('text-center'),
            Column::make('tanggal_produksi')
                ->title('Tanggal')
                ->addClass('text-center'),
            Column::make('qty_produksi')
                ->title('Qty Produksi')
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
        return 'Produksi_' . date('YmdHis');
    }
}
