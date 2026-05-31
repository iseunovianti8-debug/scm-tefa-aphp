<?php

namespace App\DataTables;

use App\Models\Orders;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class OrdersDataTable extends DataTable
{
    protected ?string $statusFilter = null;
    protected ?int $unitId = null;

    public function withStatus(?string $status): static
    {
        $this->statusFilter = $status;
        return $this;
    }

    public function withUnit(?int $unitId): static
    {
        $this->unitId = $unitId;
        return $this;
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('total', function ($row) {
                return 'Rp ' . number_format($row->total, 0, ',', '.');
            })

            ->editColumn('status', function ($row) {
                $badge = match ($row->status) {
                    'pending'  => 'warning',
                    'dibayar'  => 'primary',
                    'dikirim'  => 'info',
                    'selesai'  => 'success',
                    default    => 'secondary'
                };
                return '<span class="badge bg-' . $badge . '">' . ucfirst($row->status) . '</span>';
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d M Y H:i');
            })

            ->addColumn('action', function ($row) {
                $deleteUrl = route('penjualan.destroy', $row->id);

                return '
                    <div class="d-flex gap-1 justify-content-center">
                        <button 
                            class="btn btn-sm btn-icon btn-info"
                            title="Detail"
                            onclick="Livewire.find(document.querySelector(\'[wire\\\\:id]\').getAttribute(\'wire:id\')).edit(' . $row->id . ')">
                            <i class="bx bx-detail text-white"></i>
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

            ->addColumn('items', function ($row) {
                $html = '';
                foreach ($row->orderItems as $item) {
                    $catatan = $item->catatan ? '<br><small class="text-muted">📝 ' . e($item->catatan) . '</small>' : '';
                    $html .= '
                        <div class="mb-1">
                            <span class="fw-semibold small">' . e($item->product->nama_produk) . '</span>
                            <span class="text-muted small"> x' . $item->qty . '</span>
                            ' . $catatan . '
                        </div>
                    ';
                }
                return $html ?: '-';
            })

            ->rawColumns(['status', 'action', 'items']);
    }

    public function query(Orders $model): QueryBuilder
    {
        $query = $model->newQuery()->with(['unit_tefa', 'orderItems.product']);

        // Filter unit tefa
        if ($this->unitId) {
            $query->where('unit_tefa_id', $this->unitId);
        }

        // Filter status
        $status = request('status_filter', $this->statusFilter ?? 'semua');
        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('orders-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->responsive(true)
            ->autoWidth(false)
            ->scrollX(true)
            ->orderBy(7, 'desc')
            ->language([
                'search'            => '',
                'searchPlaceholder' => 'Search data...',
            ])
            ->buttons([
                Button::make('excel')->className('btn btn-success btn-sm'),
                Button::make('csv')->className('btn btn-info btn-sm'),
                Button::make('pdf')->className('btn btn-danger btn-sm'),
                Button::make('print')->className('btn btn-secondary btn-sm'),
                Button::make('reset')->className('btn btn-warning btn-sm'),
                Button::make('reload')->className('btn btn-secondary btn-sm'),
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('invoice')
                ->title('Invoice'),
            Column::computed('items')
                ->title('Items')
                ->searchable(false)
                ->orderable(false)
                ->addClass('text-start'),
            Column::make('nama_pembeli')
                ->title('Pembeli')
                ->addClass('text-center'),
            Column::make('no_hp')
                ->title('No HP')
                ->addClass('text-center'),
            Column::make('alamat')
                ->title('Alamat')
                ->addClass('text-center'),
            Column::make('total')
                ->title('Total')
                ->addClass('text-center'),
            Column::make('payment_method')
                ->title('Pembayaran')
                ->addClass('text-center'),
            Column::make('status')
                ->title('Status')
                ->addClass('text-center'),
            Column::make('created_at')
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
        return 'Orders_' . date('YmdHis');
    }
}