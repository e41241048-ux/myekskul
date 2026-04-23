<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\DaftarHadirItem;
use App\Models\Kegiatan;
use App\Models\KegiatanRegistration;
use App\Models\Organisasi;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        $authUser = Auth::user();

        $anggota = null;
        if ($authUser && $authUser->organisasi_id && $authUser->email) {
            $anggota = Anggota::query()
                ->where('email', (string) $authUser->email)
                ->first();
        }

        $organisasi = null;
        if ($authUser && $authUser->organisasi_id) {
            $organisasi = Organisasi::query()->find((int) $authUser->organisasi_id);
        }

        $profileFullName = (string) ($anggota?->nama_lengkap ?: ($authUser?->name ?: 'User'));

        $profileRoleLabel = (string) ($anggota?->jabatan ?: 'Anggota');
        $profileLocationLabel = (string) ($anggota?->tempat_lahir ?: ($organisasi?->nama ?: '-'));

        $profileEmail = (string) ($authUser?->email ?: ($anggota?->email ?: '-'));
        $profilePhone = (string) ($authUser?->no_wa ?: ($anggota?->no_hp ?: '-'));
        $profileClassLabel = (string) ($anggota?->kelas ?: '-');

        $profileAvatarUrl = $authUser?->foto_path
            ? asset('storage/' . $authUser->foto_path)
            : asset('images/user/user.png');

        $profileMissingFields = [];
        $fullNameValue = trim((string) ($anggota?->nama_lengkap ?: ($authUser?->name ?? '')));
        if ($fullNameValue === '') {
            $profileMissingFields[] = 'Nama Lengkap';
        }

        $emailValue = trim((string) ($authUser?->email ?: ($anggota?->email ?? '')));
        if ($emailValue === '') {
            $profileMissingFields[] = 'Alamat Email';
        }

        $phoneValue = trim((string) ($authUser?->no_wa ?: ($anggota?->no_hp ?? '')));
        if ($phoneValue === '') {
            $profileMissingFields[] = 'No. WhatsApp';
        }

        if ($anggota) {
            $kelasValue = trim((string) ($anggota->kelas ?? ''));
            if ($kelasValue === '') {
                $profileMissingFields[] = 'Kelas';
            }

            $alamatValue = trim((string) ($anggota->alamat ?? ''));
            if ($alamatValue === '') {
                $profileMissingFields[] = 'Alamat';
            }

            $tempatLahirValue = trim((string) ($anggota->tempat_lahir ?? ''));
            if ($tempatLahirValue === '') {
                $profileMissingFields[] = 'Tempat Lahir';
            }

            if (! $anggota->tanggal_lahir) {
                $profileMissingFields[] = 'Tanggal Lahir';
            }

            $agamaValue = trim((string) ($anggota->agama ?? ''));
            if ($agamaValue === '') {
                $profileMissingFields[] = 'Agama';
            }
        }

        $shouldPromptProfileCompletion = ! empty($profileMissingFields)
            && (bool) session()->get('profile_completion_prompt', false);

        if (empty($profileMissingFields)) {
            session()->forget('profile_completion_prompt');
        }

        $kegiatanItems = collect();
        $kegiatanCount = 0;
        if ($authUser && $authUser->organisasi_id) {
            $kegiatanQuery = Kegiatan::query()->where('organisasi_id', (int) $authUser->organisasi_id);
            // Ambil semua, lalu filter yang belum selesai
            $allKegiatan = $kegiatanQuery
                ->orderByDesc('tanggalmulai')
                ->get();
            $filtered = $allKegiatan->filter(function ($kegiatan) {
                return $kegiatan->status_label !== 'Selesai';
            });
            $kegiatanCount = $filtered->count();
            $kegiatanItems = $filtered->take(10)->values();
        }

        $registeredKegiatanIds = [];
        if ($authUser && $kegiatanItems->count() && Schema::hasTable('kegiatan_registrations')) {
            $registeredKegiatanIds = KegiatanRegistration::query()
                ->where('user_id', (int) $authUser->id)
                ->whereIn('kegiatan_id', $kegiatanItems->pluck('id')->all())
                ->pluck('kegiatan_id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        $attendanceTotal = 0;
        $attendanceByStatus = [];
        $kegiatanDiikutiItems = collect();
        if ($authUser && $authUser->organisasi_id) {
            $attendanceQuery = DaftarHadirItem::query()->where('daftar_hadir_items.organisasi_id', (int) $authUser->organisasi_id);

            if (! empty($anggota?->nta)) {
                $attendanceQuery->where('daftar_hadir_items.nta', (string) $anggota->nta);
            } elseif (! empty($authUser?->email)) {
                $attendanceQuery->where('daftar_hadir_items.email', (string) $authUser->email);
            } else {
                $attendanceQuery->whereRaw('1 = 0');
            }

            $attendanceTotal = (int) (clone $attendanceQuery)->count();
            $attendanceByStatus = (clone $attendanceQuery)
                ->selectRaw("COALESCE(NULLIF(TRIM(status), ''), '-') as status_label, COUNT(*) as total")
                ->groupBy('status_label')
                ->orderByDesc('total')
                ->get()
                ->mapWithKeys(fn ($row) => [(string) $row->status_label => (int) $row->total])
                ->all();

            $kegiatanDiikutiItems = (clone $attendanceQuery)
                ->select([
                    'daftar_hadir_items.id',
                    'daftar_hadir_items.daftar_hadir_id',
                    'daftar_hadir_items.status',
                    'daftar_hadirs.tanggal as tanggal',
                    'daftar_hadirs.kegiatan as kegiatan',
                    'daftar_hadirs.keterangan as keterangan',
                ])
                ->join('daftar_hadirs', 'daftar_hadirs.id', '=', 'daftar_hadir_items.daftar_hadir_id')
                ->where('daftar_hadirs.organisasi_id', (int) $authUser->organisasi_id)
                ->whereRaw("LOWER(TRIM(COALESCE(daftar_hadir_items.status, ''))) = ?", ['hadir'])
                ->orderByDesc('daftar_hadirs.tanggal')
                ->orderByDesc('daftar_hadir_items.id')
                ->limit(30)
                ->get();
        }

        // Prepare avatar and QR as data URIs to avoid CORS when exporting KTA
        $profileAvatarDataUri = null;
        try {
            if ($authUser?->foto_path) {
                // Prefer local storage public disk
                if (Storage::disk('public')->exists($authUser->foto_path)) {
                    $contents = Storage::disk('public')->get($authUser->foto_path);
                    try {
                        $mime = Storage::disk('public')->mimeType($authUser->foto_path) ?? 'image/png';
                    } catch (\Throwable $e) {
                        $ext = strtolower(pathinfo($authUser->foto_path, PATHINFO_EXTENSION));
                        $mime_map = ['png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'gif' => 'image/gif', 'webp' => 'image/webp'];
                        $mime = $mime_map[$ext] ?? 'image/png';
                    }
                    $profileAvatarDataUri = 'data:' . $mime . ';base64,' . base64_encode($contents);
                } else {
                    // Try fetching the public URL (may be remote)
                    if (! empty($profileAvatarUrl)) {
                        try {
                            $res = Http::withOptions(['verify' => false])->get($profileAvatarUrl);
                            if ($res->successful()) {
                                $contents = $res->body();
                                $mime = $res->header('Content-Type') ?: 'image/png';
                                $profileAvatarDataUri = 'data:' . $mime . ';base64,' . base64_encode($contents);
                            }
                        } catch (\Throwable $e) {
                            // ignore, leave null
                        }
                    }
                }
            }

            // Fallback to local default avatar in public path
            if (! $profileAvatarDataUri) {
                $localDefault = public_path('images/user/user.png');
                if (file_exists($localDefault)) {
                    $contents = @file_get_contents($localDefault);
                    if ($contents !== false) {
                        $finfo = finfo_open(FILEINFO_MIME_TYPE);
                        $mime = finfo_file($finfo, $localDefault) ?: 'image/png';
                        finfo_close($finfo);
                        $profileAvatarDataUri = 'data:' . $mime . ';base64,' . base64_encode($contents);
                    }
                }
            }
        } catch (\Throwable $e) {
            $profileAvatarDataUri = null;
        }

        $profileQrDataUri = null;
        try {
            $nta = $anggota?->nta ?: '';
            if ($nta !== '') {
                $qrUrl = 'https://chart.googleapis.com/chart?cht=qr&chs=200x200&chl=' . urlencode($nta);
                try {
                    $res = Http::withOptions(['verify' => false])->get($qrUrl);
                    if ($res->successful()) {
                        $profileQrDataUri = 'data:image/png;base64,' . base64_encode($res->body());
                    }
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        } catch (\Throwable $e) {
            $profileQrDataUri = null;
        }

        return view('users.dashboard.index', compact(
            'profileFullName',
            'profileRoleLabel',
            'profileLocationLabel',
            'profileEmail',
            'profilePhone',
            'profileClassLabel',
            'profileAvatarUrl',
            'profileAvatarDataUri',
            'profileQrDataUri',
            'profileMissingFields',
            'shouldPromptProfileCompletion',
            'anggota',
            'organisasi',
            'kegiatanItems',
            'kegiatanCount',
            'registeredKegiatanIds',
            'attendanceTotal',
            'attendanceByStatus',
            'kegiatanDiikutiItems',
        ));
    }

    public function daftarKegiatan(Kegiatan $kegiatan): RedirectResponse
    {
        $authUser = Auth::user();
        if (! $authUser) {
            abort(403);
        }

        if (! Schema::hasTable('kegiatan_registrations')) {
            return back()->with('error', 'Fitur daftar kegiatan belum siap. Jalankan migrasi database terlebih dahulu.');
        }

        if (! $authUser->organisasi_id) {
            abort(403);
        }

        if ((int) $kegiatan->organisasi_id !== (int) $authUser->organisasi_id) {
            abort(404);
        }

        KegiatanRegistration::query()->firstOrCreate(
            [
                'kegiatan_id' => (int) $kegiatan->id,
                'user_id' => (int) $authUser->id,
            ],
            [
                'organisasi_id' => (int) $authUser->organisasi_id,
            ]
        );

        return back()->with('success', 'Berhasil daftar kegiatan.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }

        $user = User::query()->findOrFail($userId);
        $originalEmail = (string) $user->email;

        $this->prepareProfileRequest($request, $user);

        $validated = $request->validate([
            'anggota_id' => ['nullable', 'integer', 'min:1'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_wa' => ['nullable', 'string', 'max:30'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'kelas' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'agama' => ['nullable', 'string', 'max:50'],
        ]);

        $this->updateUserModel($request, $user, $validated);
        $this->updateAnggotaModel($request, $user, $validated, $originalEmail);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }

        $validated = $request->validateWithBag('passwordUpdate', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::query()->whereKey($userId)->update([
            'password' => Hash::make((string) $validated['password']),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    private function prepareProfileRequest(Request $request, User $user): void
    {
        if ($request->hasFile('foto') && ! $request->filled('nama_lengkap') && ! $request->filled('email')) {
            $fallbackAnggota = null;
            if ($user->organisasi_id && $user->email) {
                $fallbackAnggota = Anggota::query()
                    ->where('organisasi_id', (int) $user->organisasi_id)
                    ->where('email', (string) $user->email)
                    ->first();
            }

            $request->merge([
                'nama_lengkap' => (string) ($fallbackAnggota?->nama_lengkap ?: ($user->name ?: 'User')),
                'email' => (string) $user->email,
            ]);
        }
    }

    private function updateUserModel(Request $request, User $user, array $validated): void
    {
        $fullName = trim((string) ($validated['nama_lengkap'] ?? ''));
        $userData = [
            'name' => $fullName !== '' ? $fullName : $user->name,
            'email' => (string) ($validated['email'] ?? $user->email),
        ];

        if ($request->has('no_wa')) {
            $userData['no_wa'] = ($validated['no_wa'] ?? null) ?: null;
        }

        if ($request->hasFile('foto')) {
            if ($user->foto_path && Storage::disk('public')->exists($user->foto_path)) {
                Storage::disk('public')->delete($user->foto_path);
            }
            $userData['foto_path'] = $request->file('foto')->store('profil-user', 'public');
        }

        $user->update($userData);
    }

    private function updateAnggotaModel(Request $request, User $user, array $validated, string $originalEmail): void
    {
        if (! $user->organisasi_id) return;

        $orgId = (int) $user->organisasi_id;
        $email = (string) ($validated['email'] ?? $user->email);

        $anggota = null;
        if (! empty($validated['anggota_id'])) {
            $anggota = Anggota::query()->where('organisasi_id', $orgId)->where('id', (int) $validated['anggota_id'])->first();
        }
        $anggota = $anggota ?: Anggota::query()->where('organisasi_id', $orgId)->where('email', $originalEmail)->first();
        $anggota = $anggota ?: Anggota::query()->where('organisasi_id', $orgId)->where('email', $email)->first();

        if ($anggota) {
            $fullName = trim((string) ($validated['nama_lengkap'] ?? ''));
            $anggotaData = [
                'nama_lengkap' => $fullName !== '' ? $fullName : $anggota->nama_lengkap,
                'email' => $email,
            ];

            $fieldsMap = ['no_wa' => 'no_hp', 'alamat' => 'alamat', 'tempat_lahir' => 'tempat_lahir', 'tanggal_lahir' => 'tanggal_lahir', 'agama' => 'agama', 'kelas' => 'kelas'];
            foreach ($fieldsMap as $requestKey => $dbKey) {
                if ($request->has($requestKey)) {
                    $anggotaData[$dbKey] = ($validated[$requestKey] ?? null) ?: null;
                }
            }

            $anggota->update($anggotaData);
        }
    }
}
