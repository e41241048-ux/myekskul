<!DOCTYPE html>
<html>
<head>
    <title>Rekap Inventaris</title>
    <style>
        body  { font-family: sans-serif; font-size: 12px; color: #333; }
        h1    { font-size: 16px; margin-bottom: 4px; }
        p     { margin: 2px 0; font-size: 11px; color: #555; }
        h2    { font-size: 13px; margin: 16px 0 6px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th    { background: #f2f2f2; font-weight: 600; }
        tfoot td { font-weight: 700; background: #f9f9f9; }
    </style>
</head>
<body>
    <h1>Rekap Inventaris</h1>
    <p>Dicetak: {{ now()->format('d M Y H:i') }}</p>

    <br>

    {{-- Summary --}}
    <table style="width:auto; border:none; margin-bottom:14px;">
        <tr style="border:none;">
            <td style="border:none; padding:4px 20px 4px 0;">
                <div style="font-size:10px; color:#888;">Total Jenis Barang</div>
                <div style="font-size:20px; font-weight:700;">{{ $totalItem }}</div>
            </td>
            <td style="border:none; padding:4px 20px 4px 0;">
                <div style="font-size:10px; color:#888;">Total Jumlah Barang</div>
                <div style="font-size:20px; font-weight:700; color:#3b82f6;">{{ $totalJumlah }}</div>
            </td>
            @foreach ($byKondisi as $kondisi => $stat)
                <td style="border:none; padding:4px 20px 4px 0;">
                    <div style="font-size:10px; color:#888;">Kondisi: {{ $kondisi ?: '-' }}</div>
                    <div style="font-size:20px; font-weight:700;">{{ $stat['jumlah'] }}</div>
                    <div style="font-size:10px; color:#888;">{{ $stat['count'] }} jenis</div>
                </td>
            @endforeach
        </tr>
    </table>

    {{-- Data Table --}}
    <h2>Daftar Inventaris</h2>
    <table>
        <thead>
            <tr>
                <th style="width:30px;">No</th>
                <th>Nama Barang</th>
                <th style="width:130px;">Merk</th>
                <th style="width:60px;">Jumlah</th>
                <th style="width:100px;">Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventaris as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->nama ?? '-' }}</td>
                    <td>{{ $item->merk ?? '-' }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->kondisi ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center; color:#999;">Belum ada data inventaris.</td></tr>
            @endforelse
        </tbody>
        @if ($inventaris->count() > 0)
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right;">Total</td>
                    <td>{{ $totalJumlah }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>