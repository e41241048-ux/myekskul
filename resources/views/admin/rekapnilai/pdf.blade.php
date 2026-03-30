@extends('admin.partials.app_pdf')
@section('title', 'Rekap Nilai')
@section('content')
    <div style="padding: 10px;">
        <h2 style="text-align: center;">Rekap Nilai</h2>
        <p style="text-align: center;">{{ $semesterLabel ?? '' }}</p>

        <table style="width:100%; border-collapse: collapse; margin-top: 10px;">
            <thead>
                <tr>
                    <th style="border: 1px solid #ddd; padding: 8px;">No</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">NIS</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Nama</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Kelas</th>
                    <th style="border: 1px solid #ddd; padding: 8px;">Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $i => $row)
                    <tr>
                        <td style="border:1px solid #ddd; padding:8px; text-align:center;">{{ $i + 1 }}</td>
                        <td style="border:1px solid #ddd; padding:8px;">{{ $row->student_no ?? '-' }}</td>
                        <td style="border:1px solid #ddd; padding:8px;">{{ $row->full_name ?? '-' }}</td>
                        <td style="border:1px solid #ddd; padding:8px;">{{ $row->kelas ?? '-' }}</td>
                        <td style="border:1px solid #ddd; padding:8px; text-align:center;">{{ $row->nilai ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="border:1px solid #ddd; padding:8px; text-align:center;">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
