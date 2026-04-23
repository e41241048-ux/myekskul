<!DOCTYPE html>
<html>
<head>
    <title>Rekap Nilai</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 8px; margin-bottom: 12px; }
        .title { text-align: center; font-size: 16px; font-weight: 700; letter-spacing: 0.03em; text-transform: uppercase; }
        .meta { margin: 2px 0; text-align: center; font-size: 12px; color: #374151; }
        .section-title { margin: 12px 0 6px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; }
        .org-table { width: 100%; border-collapse: collapse; }
        .org-table td { padding: 2px 0; vertical-align: top; }
        .org-table .label { width: 140px; font-weight: 600; }
        .org-table .sep { width: 12px; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table th, .table td { border: 1px solid #e5e7eb; padding: 6px 8px; text-align: left; font-size: 11px; }
        .table th { background: #f3f4f6; }
        .summary { margin-top: 6px; font-size: 11px; color: #6b7280; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Rekap Nilai</div>
        <div class="meta">Organisasi: {{ $organisasiLabel ?? '-' }}</div>
        <div class="meta">Semester: {{ $semesterLabel ?? '-' }}</div>
        <div class="meta">Dicetak: {{ now()->format('d-m-Y H:i') }}</div>
    </div>

    @if (! $showOrganisasiColumn)
        <div class="section-title">Data Organisasi</div>
        <table class="org-table">
            <tr>
                <td class="label">Nama Organisasi</td>
                <td class="sep">:</td>
                <td>{{ $profilOrganisasi?->nama ?: ($organisasiLabel ?? '-') }}</td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td class="sep">:</td>
                <td>{{ $profilOrganisasi?->alamat ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td class="sep">:</td>
                <td>{{ $profilOrganisasi?->email ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label">No. WhatsApp</td>
                <td class="sep">:</td>
                <td>{{ $profilOrganisasi?->no_wa ?: '-' }}</td>
            </tr>
        </table>
    @endif

    <div class="section-title">Daftar Nilai</div>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                @if ($showOrganisasiColumn)
                    <th>Organisasi</th>
                @endif
                <th>NTA</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $row)
                <tr>
                    <td style="text-align: center;">{{ $i + 1 }}</td>
                    @if ($showOrganisasiColumn)
                        <td>{{ $row->organisasi ?? '-' }}</td>
                    @endif
                    <td>{{ $row->nta ?? '-' }}</td>
                    <td>{{ $row->full_name ?? '-' }}</td>
                    <td>{{ $row->kelas ?? '-' }}</td>
                    <td style="text-align: center;">{{ $row->nilai ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $showOrganisasiColumn ? 6 : 5 }}" style="text-align: center;">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="summary">Total data: {{ is_countable($rows ?? null) ? count($rows) : 0 }}</div>
</body>
</html>
