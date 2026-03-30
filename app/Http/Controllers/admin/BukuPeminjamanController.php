<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\BukuPeminjaman;
use App\Models\Inventaris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BukuPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $query = BukuPeminjaman::query()->with('inventaris')->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_peminjam', 'like', "%{$search}%")
                    ->orWhere('barang', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('jumlah', 'like', "%{$search}%")
                    ->orWhere('tanggal_pinjam', 'like', "%{$search}%")
                    ->orWhere('tanggal_kembali', 'like', "%{$search}%");
            });
        }

        $peminjaman = $query->paginate($perPage)->withQueryString();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        return view('admin.peminjaman.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pinjam' => ['required', 'date'],
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'inventaris_id' => ['required', 'integer', 'min:1', 'exists:inventaris,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $inventaris = Inventaris::query()
                ->lockForUpdate()
                ->findOrFail((int) $validated['inventaris_id']);

            $jumlahPinjam = (int) $validated['jumlah'];
            if ((int) $inventaris->jumlah < $jumlahPinjam) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok inventaris tidak mencukupi. Sisa: ' . (int) $inventaris->jumlah,
                ]);
            }

            $inventaris->update([
                'jumlah' => (int) $inventaris->jumlah - $jumlahPinjam,
            ]);

            $data = $validated;
            $data['barang'] = trim($inventaris->nama . ' ' . ($inventaris->merk ?? ''));

            BukuPeminjaman::create($data);

            // Jika langsung diisi tanggal_kembali, artinya sudah dikembalikan => stok dikembalikan lagi
            if (! empty($data['tanggal_kembali'])) {
                $inventaris->update([
                    'jumlah' => (int) $inventaris->jumlah + $jumlahPinjam,
                ]);
            }
        });

        return redirect()
            ->route('adminbukupeminjaman')
            ->with('success', 'Data peminjaman berhasil disimpan: ' . $validated['nama_peminjam']);
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $peminjaman = BukuPeminjaman::query()->with('inventaris')->findOrFail((int) $validated['id']);

        return view('admin.peminjaman.edit', compact('peminjaman'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'tanggal_pinjam' => ['required', 'date'],
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'inventaris_id' => ['required', 'integer', 'min:1', 'exists:inventaris,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $peminjaman = BukuPeminjaman::query()->findOrFail((int) $validated['id']);

            $oldInventarisId = (int) $peminjaman->inventaris_id;
            $oldJumlah = (int) $peminjaman->jumlah;
            $wasReturned = ! empty($peminjaman->tanggal_kembali);

            $newInventarisId = (int) $validated['inventaris_id'];
            $newJumlah = (int) $validated['jumlah'];
            $willBeReturned = ! empty($validated['tanggal_kembali']);

            $oldInventaris = null;
            $newInventaris = null;

            // Lock rows that may be updated
            if ($oldInventarisId) {
                $oldInventaris = Inventaris::query()->lockForUpdate()->find($oldInventarisId);
            }
            if ($newInventarisId && $newInventarisId !== $oldInventarisId) {
                $newInventaris = Inventaris::query()->lockForUpdate()->findOrFail($newInventarisId);
            }
            if ($newInventarisId === $oldInventarisId) {
                $newInventaris = $oldInventaris ?: Inventaris::query()->lockForUpdate()->findOrFail($newInventarisId);
            }

            // Stock adjustment rules:
            // - When record is NOT returned => stock is reduced by jumlah.
            // - When record is returned => no net stock reduction.
            if (! $wasReturned) {
                // There is an outstanding borrow recorded in stock: oldJumlah taken from oldInventaris.
                if ($willBeReturned) {
                    // Returning now => restore old outstanding stock
                    if ($oldInventaris) {
                        $oldInventaris->update([
                            'jumlah' => (int) $oldInventaris->jumlah + $oldJumlah,
                        ]);
                    }
                } else {
                    // Still borrowed after update => adjust outstanding borrow to new values
                    if ($oldInventarisId === $newInventarisId) {
                        $diff = $newJumlah - $oldJumlah;
                        if ($diff > 0) {
                            if ((int) $newInventaris->jumlah < $diff) {
                                throw ValidationException::withMessages([
                                    'jumlah' => 'Stok inventaris tidak mencukupi untuk menambah jumlah pinjam. Sisa: ' . (int) $newInventaris->jumlah,
                                ]);
                            }
                            $newInventaris->update([
                                'jumlah' => (int) $newInventaris->jumlah - $diff,
                            ]);
                        } elseif ($diff < 0) {
                            $newInventaris->update([
                                'jumlah' => (int) $newInventaris->jumlah + abs($diff),
                            ]);
                        }
                    } else {
                        // Return old borrow to old inventaris, take new borrow from new inventaris
                        if ($oldInventaris) {
                            $oldInventaris->update([
                                'jumlah' => (int) $oldInventaris->jumlah + $oldJumlah,
                            ]);
                        }

                        if ((int) $newInventaris->jumlah < $newJumlah) {
                            throw ValidationException::withMessages([
                                'jumlah' => 'Stok inventaris tidak mencukupi. Sisa: ' . (int) $newInventaris->jumlah,
                            ]);
                        }

                        $newInventaris->update([
                            'jumlah' => (int) $newInventaris->jumlah - $newJumlah,
                        ]);
                    }
                }
            } else {
                // Previously returned => stock already net zero.
                if (! $willBeReturned) {
                    // Marking as borrowed again => take stock based on new values
                    if ((int) $newInventaris->jumlah < $newJumlah) {
                        throw ValidationException::withMessages([
                            'jumlah' => 'Stok inventaris tidak mencukupi. Sisa: ' . (int) $newInventaris->jumlah,
                        ]);
                    }

                    $newInventaris->update([
                        'jumlah' => (int) $newInventaris->jumlah - $newJumlah,
                    ]);
                }
            }

            $data = collect($validated)->except('id')->all();
            $data['barang'] = trim($newInventaris->nama . ' ' . ($newInventaris->merk ?? ''));

            $peminjaman->update($data);
        });

        return redirect()
            ->route('adminbukupeminjaman')
            ->with('success', 'Data peminjaman berhasil diperbarui: ' . $validated['nama_peminjam']);
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $peminjaman = BukuPeminjaman::query()->findOrFail((int) $validated['id']);
        $name = $peminjaman->nama_peminjam;

        DB::transaction(function () use ($peminjaman) {
            $isReturned = ! empty($peminjaman->tanggal_kembali);

            if (! $isReturned && $peminjaman->inventaris_id) {
                $inventaris = Inventaris::query()->lockForUpdate()->find($peminjaman->inventaris_id);
                if ($inventaris) {
                    $inventaris->update([
                        'jumlah' => (int) $inventaris->jumlah + (int) $peminjaman->jumlah,
                    ]);
                }
            }

            $peminjaman->delete();
        });

        return redirect()
            ->route('adminbukupeminjaman')
            ->with('success', 'Data peminjaman berhasil dihapus: ' . $name);
    }
}
