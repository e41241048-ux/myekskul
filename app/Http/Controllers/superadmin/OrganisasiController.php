<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Organisasi;
use App\Models\ProfilOrganisasi;
use App\Models\Scopes\OrganisasiScope;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrganisasiController extends Controller
{
    public function index(Request $request)
    {
        $request->session()->put('active_organisasi_id', 0);
        $perPage = (int) $request->integer('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50, 100];
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $allowedSorts = ['id', 'nama', 'admin_name', 'admin_email'];
        $sort = (string) $request->input('sort', 'nama');
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'nama';
        }

        // Build query with subselects for the first admin name/email so we can sort by them
        $query = Organisasi::query()
            ->with(['admins' => function ($query) {
                $query->orderBy('id');
            }])
            ->select('organisasi.*')
            ->selectSub(function ($q) {
                $q->from('users')
                    ->select('name')
                    ->whereColumn('users.organisasi_id', 'organisasi.id')
                    ->where('role', 'admin')
                    ->orderBy('id')
                    ->limit(1);
            }, 'admin_name')
            ->selectSub(function ($q) {
                $q->from('users')
                    ->select('email')
                    ->whereColumn('users.organisasi_id', 'organisasi.id')
                    ->where('role', 'admin')
                    ->orderBy('id')
                    ->limit(1);
            }, 'admin_email');

        // Apply ordering
        $query->orderBy($sort, $dir);

        $organisasiList = $query->paginate($perPage)->withQueryString();
        $activeOrganisasiId = 0;

        return view('superadmin.organisasi.index', compact('organisasiList', 'activeOrganisasiId', 'perPage', 'sort', 'dir'));
    }

    public function create(Request $request)
    {
        $request->session()->put('active_organisasi_id', 0);

        return view('superadmin.organisasi.create');
    }

    public function edit(Request $request, Organisasi $organisasi)
    {
        $request->session()->put('active_organisasi_id', 0);

        $organisasi->load(['admins' => function ($query) {
            $query->orderBy('id');
        }]);

        $admin = $organisasi->admins->first();

        return view('superadmin.organisasi.edit', compact('organisasi', 'admin'));
    }

    public function show(Request $request, Organisasi $organisasi)
    {
        $request->session()->put('active_organisasi_id', 0);

        $organisasi->load(['admins' => function ($query) {
            $query->orderBy('id');
        }]);

        $admin = $organisasi->admins->first();
        $profilOrganisasi = ProfilOrganisasi::query()
            ->withoutGlobalScopes()
            ->where('organisasi_id', $organisasi->id)
            ->first();

        $jumlahAnggota = Anggota::query()
            ->withoutGlobalScopes()
            ->where('organisasi_id', $organisasi->id)
            ->count();

        $kegiatanList = Kegiatan::query()
            ->withoutGlobalScope(OrganisasiScope::class)
            ->where('organisasi_id', $organisasi->id)
            ->orderByDesc('tanggalmulai')
            ->orderByDesc('id')
            ->get(['id', 'tanggalmulai', 'tanggalselesai', 'nama', 'lokasi', 'keterangan']);

        $jumlahKegiatan = $kegiatanList->count();

        return view('superadmin.organisasi.show', compact(
            'organisasi',
            'admin',
            'profilOrganisasi',
            'jumlahAnggota',
            'jumlahKegiatan',
            'kegiatanList'
        ));
    }

    public function update(Request $request, Organisasi $organisasi): RedirectResponse
    {
        $request->session()->put('active_organisasi_id', 0);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:organisasi,nama,' . $organisasi->id],
            'admin_name' => ['nullable', 'string', 'max:255'],
            'admin_email' => ['nullable', 'email', 'max:255'],
            'admin_password' => ['nullable', 'string', 'min:6'],
        ]);

        $organisasi->update([
            'nama' => $validated['nama'],
        ]);

        // Pastikan profil organisasi ada, dan sinkronkan nama.
        $profil = ProfilOrganisasi::query()
            ->withoutGlobalScopes()
            ->firstOrCreate(['organisasi_id' => $organisasi->id], []);

        if ($profil->nama !== $validated['nama']) {
            $profil->update(['nama' => $validated['nama']]);
        }

        $admin = User::query()
            ->where('organisasi_id', $organisasi->id)
            ->where('role', 'admin')
            ->orderBy('id')
            ->first();

        if ($admin) {
            $adminData = [];

            if (!empty($validated['admin_name'])) {
                $adminData['name'] = $validated['admin_name'];
            }

            if (!empty($validated['admin_email']) && $validated['admin_email'] !== $admin->email) {
                $request->validate([
                    'admin_email' => ['unique:users,email,' . $admin->id],
                ]);
                $adminData['email'] = $validated['admin_email'];

                // Sinkronkan email profil organisasi agar tampilan admin konsisten.
                $profil->update(['email' => $validated['admin_email']]);
            }

            if (!empty($validated['admin_password'])) {
                $adminData['password'] = bcrypt($validated['admin_password']);
            }

            if (!empty($adminData)) {
                $admin->update($adminData);
            }
        }

        ActivityLogger::log('updated', 'Update organisasi: ' . $organisasi->nama, $organisasi);

        return redirect()
            ->route('superadmin.organisasi.index')
            ->with('success', 'Organisasi berhasil diperbarui.');
    }

    public function updateProfil(Request $request, Organisasi $organisasi): RedirectResponse
    {
        $request->session()->put('active_organisasi_id', 0);

        $profil = ProfilOrganisasi::query()
            ->withoutGlobalScopes()
            ->firstOrCreate(['organisasi_id' => $organisasi->id], []);

        $validated = $request->validate([
            'profil_nama' => ['required', 'string', 'max:255', 'unique:organisasi,nama,' . $organisasi->id],
            'profil_email' => ['nullable', 'email', 'max:255'],
            'profil_no_wa' => ['nullable', 'string', 'max:30'],
            'profil_alamat' => ['nullable', 'string', 'max:1000'],
            'profil_foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $data = [
            'nama' => $validated['profil_nama'],
            'email' => $validated['profil_email'] ?? null,
            'no_wa' => $validated['profil_no_wa'] ?? null,
            'alamat' => $validated['profil_alamat'] ?? null,
        ];

        if ($request->hasFile('profil_foto')) {
            if ($profil->foto_path && Storage::disk('public')->exists($profil->foto_path)) {
                Storage::disk('public')->delete($profil->foto_path);
            }

            $data['foto_path'] = $request->file('profil_foto')->store('profil-organisasi', 'public');
        }

        $profil->fill($data);
        $profil->organisasi_id = $organisasi->id;
        $profil->save();

        // Sinkron nama organisasi agar konsisten.
        if ($data['nama'] !== $organisasi->nama) {
            $organisasi->update(['nama' => $data['nama']]);
        }

        return back()->with('success', 'Profil organisasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Organisasi $organisasi): RedirectResponse
    {
        $request->session()->put('active_organisasi_id', 0);

        try {
            // Permanently delete organisasi and all related data (force delete)
            $organisasi->forceDelete();
            ActivityLogger::log('deleted', 'Force-delete organisasi: ' . $organisasi->nama, $organisasi);
        } catch (QueryException $e) {
            return back()->with('error', 'Organisasi tidak bisa dihapus karena masih memiliki data terkait.');
        }

        return back()->with('success', 'Organisasi dan data terkait berhasil dihapus permanen.');
    }

    public function destroyById(Request $request): RedirectResponse
    {
        $request->session()->put('active_organisasi_id', 0);

        $validated = $request->validate([
            'id' => ['required', 'integer'],
        ]);

        $organisasi = Organisasi::query()->findOrFail($validated['id']);

        try {
            $organisasi->forceDelete();
            ActivityLogger::log('deleted', 'Force-delete organisasi: ' . $organisasi->nama, $organisasi);
        } catch (QueryException $e) {
            return back()->with('error', 'Organisasi tidak bisa dihapus karena masih memiliki data terkait.');
        }

        return back()->with('success', 'Organisasi dan data terkait berhasil dihapus permanen.');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->session()->put('active_organisasi_id', 0);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:organisasi,nama'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin_password' => ['required', 'string', 'min:6'],
        ]);

        $created = DB::transaction(function () use ($validated) {
            $organisasi = Organisasi::query()->create([
                'nama' => $validated['nama'],
            ]);

            ProfilOrganisasi::query()->withoutGlobalScopes()->create([
                'organisasi_id' => $organisasi->id,
                'nama' => $validated['nama'],
                'email' => $validated['admin_email'],
            ]);

            $admin = User::query()->create([
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => bcrypt($validated['admin_password']),
                'role' => 'admin',
                'organisasi_id' => $organisasi->id,
            ]);

            return ['organisasi' => $organisasi, 'admin' => $admin];
        });

        ActivityLogger::log('created', 'Tambah organisasi: ' . $created['organisasi']->nama, $created['organisasi']);
        ActivityLogger::log('created', 'Tambah admin organisasi: ' . $created['admin']->email, $created['admin']);

        return redirect()
            ->route('superadmin.organisasi.index')
            ->with('success', 'Organisasi dan admin berhasil ditambahkan.');
    }
}
