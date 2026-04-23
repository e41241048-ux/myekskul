<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Inventaris;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $query = Inventaris::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%")
                    ->orWhere('kondisi', 'like', "%{$search}%")
                    ->orWhere('jumlah', 'like', "%{$search}%");
            });
        }

        $inventaris = $query->paginate($perPage)->withQueryString();

        return view('admin.inventaris.index', compact('inventaris'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $results = Inventaris::query()
            ->where(function ($query) use ($q) {
                $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('merk', 'like', "%{$q}%")
                    ->orWhere('kondisi', 'like', "%{$q}%");
            })
            ->orderBy('nama')
            ->limit(10)
            ->get(['id', 'nama', 'merk', 'jumlah', 'kondisi']);

        return response()->json($results);
    }

    public function create()
    {
        return view('admin.inventaris.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'merk' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'string', 'max:255'],
        ]);
        Inventaris::create($validated);
        return redirect()
            ->route('admininventaris')
            ->with('success', 'Inventaris berhasil ditambahkan: ' . $validated['nama']);
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $inventaris = Inventaris::query()->findOrFail((int) $validated['id']);

        return view('admin.inventaris.edit', compact('inventaris'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'nama' => ['required', 'string', 'max:255'],
            'merk' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'string', 'max:255'],
        ]);

        $inventaris = Inventaris::query()->findOrFail((int) $validated['id']);
        $inventaris->update(collect($validated)->except('id')->all());

        return redirect()
            ->route('admininventaris')
            ->with('success', 'Inventaris berhasil diupdate: ' . $validated['nama']);
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $inventaris = Inventaris::query()->findOrFail((int) $validated['id']);
        $name = $inventaris->nama;
        $inventaris->delete();

        return redirect()
            ->route('admininventaris')
            ->with('success', 'Inventaris berhasil dihapus: ' . $name);
    }

    public function rekapIndex()
    {
        $inventaris = Inventaris::query()->orderBy('nama')->get();

        $totalItem   = $inventaris->count();
        $totalJumlah = $inventaris->sum('jumlah');
        $byKondisi   = $inventaris->groupBy('kondisi')->map(fn ($g) => [
            'count'  => $g->count(),
            'jumlah' => $g->sum('jumlah'),
        ]);

        return view('admin.rekapinventaris.index', compact(
            'inventaris', 'totalItem', 'totalJumlah', 'byKondisi'
        ));
    }

    public function rekapPdf()
    {
        $inventaris = Inventaris::query()->orderBy('nama')->get();

        $totalItem   = $inventaris->count();
        $totalJumlah = $inventaris->sum('jumlah');
        $byKondisi   = $inventaris->groupBy('kondisi')->map(fn ($g) => [
            'count'  => $g->count(),
            'jumlah' => $g->sum('jumlah'),
        ]);

        $pdf = Pdf::loadView('admin.rekapinventaris.pdf', compact(
            'inventaris', 'totalItem', 'totalJumlah', 'byKondisi'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('rekap-inventaris-' . date('Y-m-d') . '.pdf');
    }
}
