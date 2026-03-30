<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil & Rekap - {{ $profileFullName }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1, h2, h3 { margin: 0 0 10px 0; }
        .section { margin-bottom: 24px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #bbb; padding: 6px 8px; }
        .table th { background: #f0f0f0; }
        .label { font-weight: bold; width: 160px; display: inline-block; }
    </style>
</head>
<body>
    <h1>Profil Anggota</h1>
    <div class="section">
        <div><span class="label">Nama Lengkap:</span> {{ $profileFullName }}</div>
        <div><span class="label">NTA:</span> {{ $anggota?->nta ?: '-' }}</div>
        <div><span class="label">Tempat, Tanggal Lahir:</span> {{ $anggota?->tempat_lahir ?: '-' }}, {{ $anggota?->tanggal_lahir ? $anggota->tanggal_lahir->format('d-m-Y') : '-' }}</div>
        <div><span class="label">Kelas:</span> {{ $profileClassLabel }}</div>
        <div><span class="label">Agama:</span> {{ $anggota?->agama ?: '-' }}</div>
        <div><span class="label">Alamat:</span> {{ $anggota?->alamat ?: '-' }}</div>
        <div><span class="label">Email:</span> {{ $profileEmail }}</div>
        <div><span class="label">No. WhatsApp:</span> {{ $profilePhone }}</div>
        <div><span class="label">Jabatan:</span> {{ $profileRoleLabel }}</div>
        <div><span class="label">Organisasi:</span> {{ $organisasi?->nama ?: '-' }}</div>
    </div>

    <h2>Rekap Kehadiran</h2>
    <div class="section">
        <div><span class="label">Total Kehadiran:</span> {{ (int) ($attendanceTotal ?? 0) }}</div>
        <div><span class="label">Status Terbanyak:</span>
            @php
                $topStatus = '-';
                $topCount = 0;
                if (!empty($attendanceByStatus) && is_array($attendanceByStatus)) {
                    foreach ($attendanceByStatus as $label => $count) {
                        if ($count > $topCount) {
                            $topStatus = (string) $label;
                            $topCount = (int) $count;
                        }
                    }
                }
            @endphp
            {{ $topStatus }} ({{ (int) $topCount }})
        </div>
        <div><span class="label">Jumlah Status:</span> {{ is_array($attendanceByStatus ?? null) ? count($attendanceByStatus) : 0 }}</div>
    </div>

    <h3>Detail Status</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Status</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @if (!empty($attendanceByStatus) && is_array($attendanceByStatus))
                @foreach ($attendanceByStatus as $label => $count)
                    <tr>
                        <td>{{ $label }}</td>
                        <td>{{ (int) $count }}</td>
                    </tr>
                @endforeach
            @else
                <tr><td colspan="2">Belum ada data rekap untuk ditampilkan.</td></tr>
            @endif
        </tbody>
    </table>

    <h3 style="margin-top: 24px;">Kegiatan yang Pernah Diikuti</h3>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kegiatan</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @if (!empty($kegiatanDiikutiItems) && $kegiatanDiikutiItems->count())
                @foreach ($kegiatanDiikutiItems as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ !empty($row->tanggal) ? \Illuminate\Support\Carbon::parse($row->tanggal)->format('d-m-Y') : '-' }}</td>
                        <td>{{ $row->kegiatan ?: '-' }}</td>
                        <td>{{ (string) ($row->status ?: '-') }}</td>
                        <td>{{ \Illuminate\Support\Str::limit((string) ($row->keterangan ?? ''), 60) ?: '-' }}</td>
                    </tr>
                @endforeach
            @else
                <tr><td colspan="5">Belum ada riwayat kegiatan untuk ditampilkan.</td></tr>
            @endif
        </tbody>
    </table>
</body>
</html>
