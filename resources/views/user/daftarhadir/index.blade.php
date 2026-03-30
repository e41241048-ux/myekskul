@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-2xl font-bold mb-6">Daftar Hadir</h1>
    <div class="mb-4">
        <form method="GET" action="">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kegiatan, keterangan, tanggal..." class="form-input w-64">
            <button type="submit" class="btn btn-primary ml-2">Cari</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="table-auto w-full border">
            <thead>
                <tr>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Kegiatan</th>
                    <th class="px-4 py-2">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarHadirs as $item)
                <tr>
                    <td class="border px-4 py-2">{{ $item->tanggal }}</td>
                    <td class="border px-4 py-2">{{ $item->kegiatan }}</td>
                    <td class="border px-4 py-2">{{ $item->keterangan }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center py-4">Tidak ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        {{ $daftarHadirs->links() }}
    </div>
</div>
@endsection
