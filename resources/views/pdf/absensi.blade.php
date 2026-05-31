<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Absensi</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #1a1a1a;
        }

        .header {
            text-align: center;
            margin-bottom: 16px;
            border-bottom: 2px solid #1a1a1a;
            padding-bottom: 10px;
        }

        .header h2 {
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header p {
            font-size: 10px;
            color: #555;
            margin-top: 2px;
        }

        .unit-section {
            margin-bottom: 20px;
        }

        .unit-title {
            font-size: 11px;
            font-weight: bold;
            background-color: #2d6a4f;
            color: #fff;
            padding: 4px 8px;
            margin-bottom: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        thead th {
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            padding: 4px 3px;
            text-align: center;
            font-weight: bold;
        }

        tbody td {
            border: 1px solid #ddd;
            padding: 3px;
            text-align: center;
        }

        tbody td.nama {
            text-align: left;
            padding-left: 6px;
        }

        tbody tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        .status-H { color: #1e6b2e; font-weight: bold; }
        .status-I { color: #7d5a00; font-weight: bold; }
        .status-S { color: #0a5a8a; font-weight: bold; }
        .status-A { color: #8b1a1a; font-weight: bold; }
        .status-dash { color: #aaa; }

        .footer {
            margin-top: 24px;
            font-size: 9px;
            color: #777;
            text-align: right;
        }

        .legend {
            margin-top: 10px;
            font-size: 9px;
        }
        .legend span { margin-right: 12px; }
    </style>
</head>
<body>

    {{-- Header --}}
    <div class="header">
        <h2>Laporan Absensi Siswa</h2>
        <p>{{ $label }}</p>
    </div>

    {{-- Per Unit Tefa --}}
    @foreach ($unitTefas as $unit)
        @if ($unit->siswas->isEmpty()) @continue @endif

        <div class="unit-section">
            <div class="unit-title">Unit Tefa: {{ $unit->nama }}</div>

            <table>
                <thead>
                    <tr>
                        <th style="width:20px">#</th>
                        <th style="min-width:100px; text-align:left; padding-left:6px">Nama Siswa</th>
                        @foreach ($tanggals as $tgl)
                            <th>{{ \Carbon\Carbon::parse($tgl)->format('d/m') }}</th>
                        @endforeach
                        <th>H</th>
                        <th>I</th>
                        <th>S</th>
                        <th>A</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($unit->siswas as $idx => $siswa)
                        @php
                            // Index absensi siswa berdasarkan tanggal
                            $absensiMap = $siswa->absensis->keyBy('tanggal');
                            $rekap = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0];
                        @endphp
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="nama">{{ $siswa->nama }}</td>
                            @foreach ($tanggals as $tgl)
                                @php
                                    $abs = $absensiMap[$tgl] ?? null;
                                    $status = $abs?->status;
                                    if ($status && isset($rekap[$status])) $rekap[$status]++;
                                @endphp
                                <td>
                                    @if ($status === 'hadir')
                                        <span class="status-H">H</span>
                                    @elseif ($status === 'izin')
                                        <span class="status-I">I</span>
                                    @elseif ($status === 'sakit')
                                        <span class="status-S">S</span>
                                    @elseif ($status === 'alpha')
                                        <span class="status-A">A</span>
                                    @else
                                        <span class="status-dash">–</span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="status-H">{{ $rekap['hadir'] }}</td>
                            <td class="status-I">{{ $rekap['izin'] }}</td>
                            <td class="status-S">{{ $rekap['sakit'] }}</td>
                            <td class="status-A">{{ $rekap['alpha'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    {{-- Legenda --}}
    <div class="legend">
        <strong>Keterangan:</strong>
        <span class="status-H">H = Hadir</span>
        <span class="status-I">I = Izin</span>
        <span class="status-S">S = Sakit</span>
        <span class="status-A">A = Alpha</span>
    </div>

    <div class="footer">
        Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }}
    </div>

</body>
</html>
