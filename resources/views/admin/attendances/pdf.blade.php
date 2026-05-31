<!doctype html><html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:11px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:6px;text-align:left}th{background:#f1f5f9}</style></head><body>
<h2>Laporan Absensi DIRA</h2>
<table><thead><tr>@foreach(['Nama','Tanggal','Shift','Jam masuk','Jam keluar','Status','Lokasi','Jarak','Total menit','Keterangan'] as $head)<th>{{ $head }}</th>@endforeach</tr></thead><tbody>
@foreach($rows as $row)<tr>@foreach($row as $value)<td>{{ $value }}</td>@endforeach</tr>@endforeach
</tbody></table></body></html>
