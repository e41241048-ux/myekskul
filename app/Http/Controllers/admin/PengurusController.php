<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Pengurus;
use App\Models\RoleMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengurusController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $query = Pengurus::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $pengurus = $query->paginate($perPage)->withQueryString();

        return view('admin.pengurus.index', compact('pengurus'));
    }

    public function create()
    {
        $anggota = Anggota::query()
            ->orderBy('nama_lengkap')
            ->get(['id', 'nta', 'nama_lengkap']);

        // Hak akses groups (as requested): Data Anggota, Administrasi, Keuangan, Kegiatan
        $menuKeyOptions = ['dataanggota', 'administrasi', 'keuangan', 'kegiatan'];

        return view('admin.pengurus.create', compact('anggota', 'menuKeyOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => ['required', 'integer', 'min:1', 'exists:anggota,id'],
            'position' => ['required', 'in:Ketua,Bendahara,Sekretaris'],
        ]);

        $pengurus = DB::transaction(function () use ($validated) {
            $anggota = Anggota::query()->findOrFail((int) $validated['anggota_id']);

            $pengurus = Pengurus::create([
                'anggota_id' => (int) $anggota->id,
                'full_name' => (string) $anggota->nama_lengkap,
                'gender' => (string) $anggota->gender,
                'position' => (string) $validated['position'],
                'email' => $anggota->email,
                'phone' => $anggota->no_hp,
            ]);

            $anggota->update([
                'jabatan' => (string) $validated['position'],
            ]);

            // Jika ada menu_key yang dikirim, buat role_menu untuk jabatan ini
            $menuKeys = request()->input('menu_key', []);
            if (is_array($menuKeys) && count($menuKeys) > 0) {
                $groupToKeys = [
                    'dataanggota' => ['anggota', 'pengurus', 'penilaian'],
                    'administrasi' => ['bukuinduk', 'bukutamu', 'bukupeminjaman', 'daftarhadir', 'surat', 'inventaris'],
                    'keuangan' => ['bukukas', 'iurananggota', 'peminjamankas'],
                    'kegiatan' => ['kegiatan'],
                ];

                // Replace previous jabatan-based permissions for these modules
                $managedKeys = [];
                foreach ($groupToKeys as $keys) {
                    foreach ($keys as $k) {
                        $managedKeys[] = \App\Helpers\MenuKeyHelper::normalize((string) $k);
                    }
                }
                $managedKeys = array_values(array_unique(array_filter($managedKeys)));
                if (! empty($managedKeys)) {
                    RoleMenu::query()
                        ->whereNull('role')
                        ->whereNull('anggota_id')
                        ->where('jabatan', $validated['position'])
                        ->whereIn('menu_key', $managedKeys)
                        ->delete();
                }

                $expanded = [];
                foreach ($menuKeys as $menuKey) {
                    $key = \App\Helpers\MenuKeyHelper::normalize((string) $menuKey);
                    if ($key === '') {
                        continue;
                    }

                    if (isset($groupToKeys[$key])) {
                        foreach ($groupToKeys[$key] as $k) {
                            $expanded[] = \App\Helpers\MenuKeyHelper::normalize((string) $k);
                        }
                        continue;
                    }

                    // Backward compatible: allow storing direct module keys
                    $expanded[] = $key;
                }

                $expanded = array_values(array_unique(array_filter($expanded)));
                foreach ($expanded as $key) {
                    RoleMenu::updateOrCreate(
                        [
                            'role' => null,
                            'jabatan' => $validated['position'],
                            'menu_key' => $key,
                        ],
                        ['anggota_id' => null]
                    );
                }
            }

            return $pengurus;
        });

        return redirect()
            ->route('adminpengurus')
            ->with('success', 'Pengurus berhasil ditambahkan: ' . $pengurus->full_name);
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $pengurus = Pengurus::query()->findOrFail((int) $validated['id']);

        $anggota = Anggota::query()
            ->orderBy('nama_lengkap')
            ->get(['id', 'nta', 'nama_lengkap']);

        $groupToKeys = [
            'dataanggota' => ['anggota', 'pengurus', 'penilaian'],
            'administrasi' => ['bukuinduk', 'bukutamu', 'bukupeminjaman', 'daftarhadir', 'surat', 'inventaris'],
            'keuangan' => ['bukukas', 'iurananggota', 'peminjamankas'],
            'kegiatan' => ['kegiatan'],
        ];

        $menuKeyOptions = ['dataanggota', 'administrasi', 'keuangan', 'kegiatan'];

        // Ambil menu_key yang aktif untuk jabatan ini
        $selectedMenuKeys = \App\Models\RoleMenu::query()
            ->whereNull('role')
            ->whereNull('anggota_id')
            ->where('jabatan', $pengurus->position)
            ->pluck('menu_key')
            ->toArray();

        return view('admin.pengurus.edit', compact('pengurus', 'anggota', 'menuKeyOptions', 'selectedMenuKeys', 'groupToKeys'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'anggota_id' => ['required', 'integer', 'min:1', 'exists:anggota,id'],
            'position' => ['required', 'in:Ketua,Bendahara,Sekretaris'],
        ]);

        $pengurus = DB::transaction(function () use ($validated) {
            $pengurus = Pengurus::query()->findOrFail((int) $validated['id']);
            $anggota = Anggota::query()->findOrFail((int) $validated['anggota_id']);

            $pengurus->update([
                'anggota_id' => (int) $anggota->id,
                'full_name' => (string) $anggota->nama_lengkap,
                'gender' => (string) $anggota->gender,
                'position' => (string) $validated['position'],
                'email' => $anggota->email,
                'phone' => $anggota->no_hp,
            ]);

            $anggota->update([
                'jabatan' => (string) $validated['position'],
            ]);

            return $pengurus;
        });

        return redirect()
            ->route('adminpengurus')
            ->with('success', 'Pengurus berhasil diupdate: ' . $pengurus->full_name);
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $pengurus = Pengurus::query()->findOrFail((int) $validated['id']);
        $name = $pengurus->full_name;

        DB::transaction(function () use ($pengurus) {
            $anggotaId = $pengurus->anggota_id ? (int) $pengurus->anggota_id : null;

            $pengurus->delete();

            if ($anggotaId === null) {
                return;
            }

            $stillPengurus = Pengurus::query()->where('anggota_id', $anggotaId)->exists();
            if ($stillPengurus) {
                return;
            }

            Anggota::query()
                ->whereKey($anggotaId)
                ->update(['jabatan' => 'Anggota']);
        });

        return redirect()
            ->route('adminpengurus')
            ->with('success', 'Pengurus berhasil dihapus: ' . $name);
    }
}
