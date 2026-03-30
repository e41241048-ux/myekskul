<!DOCTYPE html>
<html>

<head>
    <title>Rekap Daftar Hadir - {{ $bulan }}</title>
    <style>
        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
            font-size: 11px;
        }

        th {
            background-color: #f2f2f2;
        }

        h1 {
            text-align: center;
        }
    </style>
</head>

<body>
    <h1>Rekap Daftar Hadir Bulan {{ $bulan }}</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NTA</th>
                <th>Nama Lengkap</th>
                <th>Jenis Kelamin</th>
                <th>Total</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alfa</th>
                <th>Belum Diisi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($anggotaRows as $index => $anggota)
                @php
                    $stat = $rekapByMember->get((int) $anggota->id);
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $anggota->nta ?? '-' }}</td>
                    <td>{{ $anggota->full_name ?? '-' }}</td>
                    <td>{{ $anggota->gender ?? '-' }}</td>
                    <td>{{ (int) ($stat->total ?? 0) }}</td>
                    <td>{{ (int) ($stat->hadir ?? 0) }}</td>
                    <td>{{ (int) ($stat->izin ?? 0) }}</td>
                    <td>{{ (int) ($stat->sakit ?? 0) }}</td>
                    <td>{{ (int) ($stat->alfa ?? 0) }}</td>
                    <td>{{ (int) ($stat->belum_diisi ?? 0) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center;">
                        Belum ada data anggota.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>