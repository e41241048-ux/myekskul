<!DOCTYPE html>
<html>
<head>
    <title>Rekap Surat{{ $bulan ? ' - ' . $bulan : '' }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        h1   { font-size: 16px; margin-bottom: 4px; }
        h2   { font-size: 13px; margin: 18px 0 6px; }
        p    { margin: 2px 0; font-size: 11px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f2f2f2; font-weight: 600; }
    </style>
</head>
<body>
    <h1>Rekap Surat</h1>
    <p>
        @if ($bulan && $bulan !== 'all')
            Periode: {{ $bulan }}
        @else
            Periode: Semua Bulan
        @endif
    </p>
    <p>Dicetak: {{ now()->format('d M Y H:i') }}</p>

    <br>

    <table style="width:auto; border:none; margin-bottom:14px;">
        <tr style="border:none;">
            <td style="border:none; padding:4px 16px 4px 0;">
                <div style="font-size:10px; color:#888;">Total Surat Masuk</div>
                <div style="font-size:20px; font-weight:700;">{{ $suratMasuk->count() }}</div>
            </td>
            <td style="border:none; padding:4px 16px 4px 0;">
                <div style="font-size:10px; color:#888;">Total Surat Keluar</div>
                <div style="font-size:20px; font-weight:700;">{{ $suratKeluar->count() }}</div>
            </td>
            <td style="border:none; padding:4px 0;">
                <div style="font-size:10px; color:#888;">Total Keseluruhan</div>
                <div style="font-size:20px; font-weight:700; color:#3b82f6;">{{ $suratMasuk->count() + $suratKeluar->count() }}</div>
            </td>
        </tr>
    </table>

    <h2>Surat Masuk</h2>
    <table>
        <thead>
            <tr>
                <th style="width:30px;">No</th>
                <th style="width:90px;">Tanggal</th>
                <th style="width:130px;">No. Surat</th>
                <th style="width:130px;">Pengirim</th>
                <th>Perihal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($suratMasuk as $i => $surat)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ optional($surat->tanggal)->format('d M Y') ?? '-' }}</td>
                    <td>{{ $surat->no_surat ?? '-' }}</td>
                    <td>{{ $surat->pengirim ?? '-' }}</td>
                    <td>{{ $surat->perihal ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#999;">Tidak ada surat masuk.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Surat Keluar</h2>
    <table>
        <thead>
            <tr>
                <th style="width:30px;">No</th>
                <th style="width:90px;">Tanggal</th>
                <th style="width:130px;">No. Surat</th>
                <th style="width:130px;">Tujuan</th>
                <th>Perihal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($suratKeluar as $i => $surat)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ optional($surat->tanggal)->format('d M Y') ?? '-' }}</td>
                    <td>{{ $surat->no_surat ?? '-' }}</td>
                    <td>{{ $surat->tujuan ?? '-' }}</td>
                    <td>{{ $surat->perihal ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#999;">Tidak ada surat keluar.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>