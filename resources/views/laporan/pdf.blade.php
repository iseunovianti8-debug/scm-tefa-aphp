<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - {{ $periodeLabel }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1e293b;
            background: #fff;
        }

        /* ====== HEADER ====== */
        .header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: #fff;
            padding: 18px 24px;
            margin-bottom: 16px;
            border-radius: 4px;
        }
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .header h1 {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.3px;
            margin-bottom: 2px;
        }
        .header .subtitle {
            font-size: 11px;
            opacity: 0.85;
        }
        .header .badge-periode {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.4);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .header-meta {
            margin-top: 12px;
            font-size: 10px;
            opacity: 0.8;
        }

        /* ====== SUMMARY CARDS ====== */
        .summary-grid {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
        }
        .summary-card {
            flex: 1;
            border-radius: 6px;
            padding: 12px 14px;
            border-left: 4px solid;
        }
        .summary-card.pemasukan  { border-color: #22c55e; background: #f0fdf4; }
        .summary-card.pengeluaran{ border-color: #ef4444; background: #fef2f2; }
        .summary-card.laba       { border-color: #3b82f6; background: #eff6ff; }
        .summary-card.rugi       { border-color: #f59e0b; background: #fffbeb; }
        .summary-card .label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
            opacity: 0.6;
            margin-bottom: 4px;
        }
        .summary-card .value {
            font-size: 13px;
            font-weight: 700;
        }
        .summary-card.pemasukan  .value { color: #16a34a; }
        .summary-card.pengeluaran .value { color: #dc2626; }
        .summary-card.laba       .value { color: #2563eb; }
        .summary-card.rugi       .value { color: #d97706; }

        /* ====== SECTION TITLE ====== */
        .section-title {
            font-size: 12px;
            font-weight: 700;
            color: #1e40af;
            border-bottom: 2px solid #dbeafe;
            padding-bottom: 5px;
            margin-bottom: 10px;
            margin-top: 16px;
        }

        /* ====== TABLE ====== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        thead tr {
            background: #1e40af;
            color: #fff;
        }
        thead th {
            padding: 8px 10px;
            text-align: left;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        tbody tr { border-bottom: 1px solid #e2e8f0; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody td {
            padding: 7px 10px;
            vertical-align: top;
            font-size: 10px;
        }
        tfoot tr { background: #f1f5f9; }
        tfoot td {
            padding: 8px 10px;
            font-weight: 700;
            font-size: 10px;
            border-top: 2px solid #cbd5e1;
        }

        /* ====== BADGE ====== */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-pemasukan  { background: #dcfce7; color: #166534; }
        .badge-pengeluaran{ background: #fee2e2; color: #991b1b; }

        /* ====== DETAIL ITEMS ====== */
        .detail-list {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .detail-list li {
            padding: 1px 0;
            font-size: 9.5px;
            color: #475569;
        }
        .detail-list li::before {
            content: '▸ ';
            color: #94a3b8;
        }

        /* ====== BULANAN TABLE (tahunan) ====== */
        .table-bulanan thead tr { background: #0f172a; }

        /* ====== FOOTER ====== */
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 9px;
            color: #94a3b8;
        }

        /* ====== LABA/RUGI ====== */
        .text-laba { color: #16a34a; font-weight: 700; }
        .text-rugi { color: #dc2626; font-weight: 700; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="header-top">
            <div>
                <h1>Laporan Keuangan</h1>
                <div class="subtitle">
                    Tefa APHP
                    @if($unitTefa) &bull; {{ $unitTefa->nama_unit }} @endif
                </div>
            </div>
            <div class="badge-periode">{{ strtoupper($periode) }}</div>
        </div>
        <div class="header-meta">
            Periode: <strong>{{ $periodeLabel }}</strong>
            &nbsp;&bull;&nbsp;
            Dicetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }}
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="summary-grid">
        <div class="summary-card pemasukan">
            <div class="label">Total Pemasukan</div>
            <div class="value">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card pengeluaran">
            <div class="label">Total Pengeluaran</div>
            <div class="value">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card laba">
            <div class="label">Laba</div>
            <div class="value">Rp {{ number_format($laba, 0, ',', '.') }}</div>
        </div>
        <div class="summary-card rugi">
            <div class="label">Rugi</div>
            <div class="value">Rp {{ number_format($rugi, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- RINGKASAN PER UNIT TEFA --}}
    <div class="section-title">Ringkasan Per Unit Tefa</div>
    <table>
        <thead>
            <tr>
                <th>Unit Tefa</th>
                <th>Total Pemasukan</th>
                <th>Total Pengeluaran</th>
                <th>Laba / Rugi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ringkasanPerUnit as $item)
            @php $selisih = $item['total_pemasukan'] - $item['total_pengeluaran']; @endphp
            <tr>
                <td>{{ $item['unit_tefa']->nama_unit ?? '-' }}</td>
                <td>Rp {{ number_format($item['total_pemasukan'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($item['total_pengeluaran'], 0, ',', '.') }}</td>
                <td>
                    @if($selisih >= 0)
                        <span class="text-laba">Laba Rp {{ number_format($selisih, 0, ',', '.') }}</span>
                    @else
                        <span class="text-rugi">Rugi Rp {{ number_format(abs($selisih), 0, ',', '.') }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:#94a3b8;">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- RINGKASAN BULANAN (khusus laporan tahunan) --}}
    @if($periode === 'tahunan' && $ringkasanBulanan)
    <div class="section-title">Ringkasan Per Bulan — Tahun {{ $tahun }}</div>
    <table class="table-bulanan">
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Total Pemasukan</th>
                <th>Total Pengeluaran</th>
                <th>Laba / Rugi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ringkasanBulanan as $rb)
            @php $sel = $rb['total_pemasukan'] - $rb['total_pengeluaran']; @endphp
            <tr>
                <td>{{ $rb['bulan'] }}</td>
                <td>Rp {{ number_format($rb['total_pemasukan'], 0, ',', '.') }}</td>
                <td>Rp {{ number_format($rb['total_pengeluaran'], 0, ',', '.') }}</td>
                <td>
                    @if($sel >= 0)
                        <span class="text-laba">Laba Rp {{ number_format($sel, 0, ',', '.') }}</span>
                    @else
                        <span class="text-rugi">Rugi Rp {{ number_format(abs($sel), 0, ',', '.') }}</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td>TOTAL</td>
                <td>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                <td>
                    @if($laba > 0)
                        <span class="text-laba">Laba Rp {{ number_format($laba, 0, ',', '.') }}</span>
                    @else
                        <span class="text-rugi">Rugi Rp {{ number_format($rugi, 0, ',', '.') }}</span>
                    @endif
                </td>
            </tr>
        </tfoot>
    </table>
    @endif

    {{-- DETAIL TRANSAKSI --}}
    <div class="section-title">Detail Transaksi</div>
    <table>
        <thead>
            <tr>
                <th style="width:28px;">No</th>
                <th style="width:70px;">Tanggal</th>
                <th style="width:80px;">Unit Tefa</th>
                <th style="width:65px;">Tipe</th>
                <th>Keterangan</th>
                <th>Detail Produk / Bahan</th>
                <th style="width:90px;" class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporans as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                <td>{{ $item->unit_tefa->nama_unit ?? '-' }}</td>
                <td>
                    <span class="badge {{ $item->tipe === 'pemasukan' ? 'badge-pemasukan' : 'badge-pengeluaran' }}">
                        {{ ucfirst($item->tipe) }}
                    </span>
                </td>
                <td>{{ $item->keterangan }}</td>
                <td>
                    @if(!empty($item->detail_items) && $item->detail_items->count())
                        <ul class="detail-list">
                            @if($item->tipe === 'pemasukan')
                                @foreach($item->detail_items as $detail)
                                    <li>{{ $detail->nama_produk }} &times;{{ $detail->qty }} (Rp {{ number_format($detail->harga, 0, ',', '.') }})</li>
                                @endforeach
                            @else
                                @foreach($item->detail_items as $detail)
                                    <li>{{ $detail->nama_bahan }} {{ $detail->qty }} {{ $detail->satuan ?? '' }} (Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}/sat)</li>
                                @endforeach
                            @endif
                        </ul>
                    @else
                        <span style="color:#94a3b8;">-</span>
                    @endif
                </td>
                <td class="text-right" style="font-weight:600;">
                    Rp {{ number_format($item->nominal, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:#94a3b8;padding:20px;">
                    Tidak ada transaksi pada periode ini.
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" style="text-align:right;">Total Pemasukan</td>
                <td class="text-right text-laba">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="6" style="text-align:right;">Total Pengeluaran</td>
                <td class="text-right text-rugi">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="6" style="text-align:right;">
                    @if($laba > 0) Laba @else Rugi @endif
                </td>
                <td class="text-right {{ $laba > 0 ? 'text-laba' : 'text-rugi' }}">
                    Rp {{ number_format($laba > 0 ? $laba : $rugi, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <div>Tefa APHP &copy; {{ $tahun }} &mdash; Laporan ini digenerate otomatis oleh sistem</div>
        <div>Periode: {{ $periodeLabel }}</div>
    </div>

</body>
</html>
