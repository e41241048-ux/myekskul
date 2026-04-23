<!DOCTYPE html>
<html>
<head>
    <title>Rekap Kegiatan - {{ $bulan ?? '' }}</title>
    <style>
        body { font-family: sans-serif; font-size:12px }
        table { width:100%; border-collapse: collapse }
        th, td { border:1px solid #ccc; padding:8px; text-align:left }
        th { background:#f2f2f2 }
    </style>
</head>
<body>
    <h1>Rekap Kegiatan {{ $bulan ? 'Bulan '.$bulan : '' }}</h1>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Mulai</th>
                <th>Nama</th>
                <th>Lokasi</th>
                <th>Registrasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $row)
                <tr>
                    <td style="vertical-align: top">{{ $i + 1 }}</td>
                    <td style="vertical-align: top">{{ optional($row->tanggalmulai)->format('d M Y') }}</td>
                    <td style="vertical-align: top">{{ $row->nama }}</td>
                    <td style="vertical-align: top">{{ $row->lokasi ?? '-' }}</td>
                    <td>
                        @if(!empty($row->registrations) && count($row->registrations) > 0)
                            @foreach($row->registrations as $reg)
                                <div>
                                    {{ $reg->name }}@if(!empty($reg->status) && $reg->status === 'Hadir') (Hadir)@endif
                                </div>
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>