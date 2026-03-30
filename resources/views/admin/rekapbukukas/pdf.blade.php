<!DOCTYPE html>
<html>

<head>
    <title>Rekap Buku Kas</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            text-align: left;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }

        h1 {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-capitalize {
            text-transform: capitalize;
        }

        .summary-section {
            margin-top: 20px;
            width: 100%;
            overflow: auto;
        }

        .summary-table {
            width: 40%;
            float: right;
        }
    </style>
</head>

<body>
    <h1>Rekap Buku Kas</h1>
    @if (!empty($search))
        <p>Periode: <strong>"{{ $search }}"</strong></p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Debet</th>
                <th>Kredit</th>
                <th class="text-right">Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bukukas as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>Rp {{ number_format($item->debet ?? $item->nominal, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->kredit ?? 0, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->saldo ?? 0, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-section">
        <table class="summary-table">
            <tr>
                <td>Total Pemasukan</td>
                <td class="text-right">Rp {{ number_format($totalMasuk ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Total Pengeluaran</td>
                <td class="text-right">Rp {{ number_format($totalKeluar ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Saldo Akhir</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($saldo ?? 0, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>
</body>

</html>