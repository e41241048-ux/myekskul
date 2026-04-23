<!DOCTYPE html>
<html>

<head>
    <title>Rekap Daftar Hadir - {{ $bulan }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 18px;
            color: #000;
        }

        h1 {
            text-align: center;
            text-transform: uppercase;
            font-size: 18px;
            margin-bottom: 18px;
            font-weight: 700;
        }

        .header-info {
            margin-bottom: 12px;
            font-size: 12px;
        }

        .header-info .row {
            display: flex;
            gap: 8px;
            align-items: baseline;
            margin-bottom: 4px;
        }

        .label {
            min-width: 120px;
            display: inline-block;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 11px;
        }

        th,
        td {
            border: 1px solid #000; /* Garis lebih tegas seperti di gambar */
            padding: 6px 4px;
            vertical-align: middle;
        }

        th {
            background-color: #fff;
            font-weight: 600;
        }

        th:first-child,
        td:first-child {
            width: 30px;
            text-align: center;
        }

        th:nth-child(2), td:nth-child(2) {
            width: 110px;
            text-align: center;
        }

        th:nth-child(3), td:nth-child(3) {
            width: 240px;
            text-align: left;
            padding-left: 8px;
        }

        th:nth-child(4), td:nth-child(4) {
            width: 120px;
        }

        /* make date columns smaller */
        thead th.date, tbody td.date {
            width: 60px;
            font-weight: 500;
        }

        td { text-align: center; }

        td.name { text-align: left; }
    </style>
</head>

<body>
    <h1>REKAP DAFTAR HADIR</h1>

    @php
        $monthMap = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
        ];

        // Determine header label/value depending on selected 'bulan'
        $headerLabel = 'Bulan';
        $headerValue = '';

        if (isset($bulan) && $bulan !== '' && $bulan !== 'all') {
            $parts = explode('-', (string) $bulan);
            if (count($parts) === 2) {
                $m = $parts[1];
                $headerValue = $monthMap[$m] ?? $bulan;
            } else {
                $headerValue = $bulan;
            }
        } elseif (isset($bulan) && $bulan === 'all') {
            // For 'all' show the year (or period) based on available items (controller provides $years)
            $years = $years ?? [];

            if (count($years) === 1) {
                $headerLabel = 'Tahun';
                $headerValue = $years[0];
            } elseif (count($years) > 1) {
                $yrInts = array_map('intval', $years);
                sort($yrInts);
                $headerLabel = 'Periode';
                $headerValue = $yrInts[0] . ' - ' . end($yrInts);
            } else {
                $headerLabel = 'Tahun';
                $headerValue = '';
            }
        } else {
            $headerValue = ($bulan === 'all') ? 'Semua Bulan' : ($bulan ?? '');
        }
    @endphp

    <div class="header-info">
        <div><span class="label">Ektrakulikuler</span>: Pramuka</div>
        <div><span class="label">{{ $headerLabel }}</span>: {{ $headerValue }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2">No.</th>
                <th rowspan="2">NTA</th>
                <th rowspan="2">Nama Lengkap</th>
                <th rowspan="2">Jenis Kelamin</th>
                <th colspan="{{ max(1, count($dates ?? [])) }}">{{ ($bulan ?? '') === 'all' ? 'Bulan' : 'Tanggal' }}</th> <th rowspan="2">Total</th>
            </tr>
            <tr>
                    @forelse($dates ?? [] as $date)
                        @if(isset($bulan) && $bulan === 'all')
                            <th class="date">{{ $monthMap[$date] ?? $date }}</th>
                        @else
                            <th class="date">{{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}</th>
                        @endif
                    @empty
                        <th class="date">-</th>
                    @endforelse
            </tr>
        </thead>
        <tbody>
            @forelse ($anggotaRows as $index => $anggota)
                @php
                    $stat = $rekapByMember->get((int) $anggota->id);
                @endphp
                <tr>
                    <td>{{ $index + 1 }}.</td>
                    <td>{{ $anggota->nta ?? '-' }}</td>
                    <td class="name">{{ $anggota->nama_lengkap ?? '-' }}</td>
                    <td>{{ $anggota->gender == 'L' ? 'Laki - Laki' : 'Perempuan' }}</td>
                    
                    {{-- Loop status kehadiran per tanggal --}}
                    @forelse($dates ?? [] as $date)
                        <td class="date">
                            {{-- Sesuaikan logic ini dengan data kehadiran Anda --}}
                            {{ $kehadiran[$anggota->id][$date] ?? '' }}
                        </td>
                    @empty
                        <td class="date">-</td>
                    @endforelse

                    <td>{{ (int) ($stat->hadir ?? 0) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 5 + count($dates ?? []) }}" style="text-align: center;">
                        Belum ada data anggota.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>