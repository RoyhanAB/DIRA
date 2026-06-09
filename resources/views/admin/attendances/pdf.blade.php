<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { color: #0f172a; font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1, h2, p { margin: 0; }
        .header { border-bottom: 2px solid #1e293b; padding-bottom: 14px; }
        .brand { color: #1e40af; font-size: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .title { font-size: 24px; font-weight: bold; margin-top: 4px; }
        .muted { color: #64748b; }
        .meta { margin-top: 8px; }
        .summary { margin: 16px 0; width: 100%; }
        .summary td { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; }
        .summary-label { color: #64748b; font-size: 9px; font-weight: bold; text-transform: uppercase; }
        .summary-value { font-size: 20px; font-weight: bold; margin-top: 4px; }
        table.report { border-collapse: collapse; width: 100%; }
        table.report th { background: #1e293b; color: white; font-size: 9px; padding: 8px 6px; text-align: left; text-transform: uppercase; }
        table.report td { border-bottom: 1px solid #e2e8f0; padding: 7px 6px; vertical-align: top; }
        table.report tr:nth-child(even) td { background: #f8fafc; }
        .footer { bottom: 0; color: #94a3b8; font-size: 9px; left: 0; position: fixed; right: 0; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <p class="brand">DIRA</p>
        <h1 class="title">Laporan Absensi</h1>
        <p class="meta muted">Dibuat pada {{ $generatedAt->format('d M Y H:i') }}. Total baris: {{ $rows->count() }}.</p>
    </div>

    <table class="summary">
        <tr>
            @foreach ([
                'Hadir' => $summary['present'],
                'Terlambat' => $summary['late'],
                'Izin/Cuti' => $summary['leave'],
                'Tidak hadir' => $summary['absent'],
                'Luar radius' => $summary['outside_radius'],
            ] as $label => $value)
                <td>
                    <p class="summary-label">{{ $label }}</p>
                    <p class="summary-value">{{ $value }}</p>
                </td>
            @endforeach
        </tr>
    </table>

    <table class="report">
        <thead>
            <tr>
                @foreach(['Nama','Tanggal','Shift','Masuk','Keluar','Status','Lokasi','Jarak','Total menit','Keterangan'] as $head)
                    <th>{{ $head }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $row['Nama'] }}</td>
                    <td>{{ $row['Tanggal'] }}</td>
                    <td>{{ $row['Shift'] }}</td>
                    <td>{{ $row['Jam masuk'] }}</td>
                    <td>{{ $row['Jam keluar'] }}</td>
                    <td>{{ str($row['Status'])->replace('_', ' ')->title() }}</td>
                    <td>{{ str($row['Lokasi'])->replace('_', ' ')->title() }}</td>
                    <td>{{ $row['Jarak'] }}</td>
                    <td>{{ $row['Total menit'] }}</td>
                    <td>{{ $row['Keterangan'] ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="10">Tidak ada data untuk filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">DIRA Digital Attendance & Reporting Assistant</div>
</body>
</html>
