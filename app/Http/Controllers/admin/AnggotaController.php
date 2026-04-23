<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use App\Models\DaftarHadirItem;
use App\Models\PenilaianNilai;
use App\Models\ProfilOrganisasi;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $allowedSorts = ['id', 'nta', 'nama_lengkap', 'gender', 'kelas', 'jabatan', 'email', 'tanggal_lahir'];
        $sort = (string) $request->input('sort', 'id');
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }

        $query = Anggota::query()->orderBy($sort, $dir);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nta', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $anggota = $query->paginate($perPage)->withQueryString();

        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['required', 'date'],
            'kelas' => ['nullable', 'string', 'max:20'],
            'agama' => ['nullable', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            // Pesan Kustom Bahasa Indonesia
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        $anggota = DB::transaction(function () use ($validated) {
            $nta = $this->generateNtaFromTanggalLahir($validated['tanggal_lahir']);

            $anggota = Anggota::create([
                'nta' => $nta,
                'nama_lengkap' => $validated['nama_lengkap'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'gender' => $validated['gender'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'kelas' => $validated['kelas'] ?? null,
                'agama' => $validated['agama'] ?? null,
                'jabatan' => 'Anggota',
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'] ?? null,
            ]);

            User::create([
                'name' => $anggota->nama_lengkap,
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'user',
                'organisasi_id' => $anggota->organisasi_id,
                'no_wa' => $validated['no_hp'] ?? null,
            ]);

            return $anggota;
        });

        ActivityLogger::log('created', 'Tambah anggota: ' . $anggota->nama_lengkap, $anggota);

        return redirect()
            ->route('adminanggota')
            ->with('success', 'Anggota berhasil ditambahkan: ' . $validated['nama_lengkap']);
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $anggota = Anggota::query()->findOrFail((int) $validated['id']);

        return view('admin.anggota.edit', compact('anggota'));
    }

    public function show(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $anggota = Anggota::query()->findOrFail((int) $validated['id']);

        $anggotaUser = null;
        if ($anggota->email) {
            $anggotaUserQuery = User::query()->where('email', (string) $anggota->email);
            if ($anggota->organisasi_id) {
                $anggotaUserQuery->where('organisasi_id', (int) $anggota->organisasi_id);
            }
            $anggotaUser = $anggotaUserQuery->first();
        }

        $anggotaAvatarUrl = $anggotaUser?->foto_path
            ? asset('storage/' . $anggotaUser->foto_path)
            : null;

        $profilOrganisasi = ProfilOrganisasi::query()->first();

        $riwayatKegiatan = DaftarHadirItem::query()
            ->join('daftar_hadirs', 'daftar_hadir_items.daftar_hadir_id', '=', 'daftar_hadirs.id')
            ->where('daftar_hadir_items.member_no', (int) $anggota->id)
            ->whereNotNull('daftar_hadir_items.status')
            ->where('daftar_hadir_items.status', '!=', '')
            ->orderByDesc('daftar_hadirs.tanggal')
            ->get([
                'daftar_hadirs.tanggal as tanggal',
                'daftar_hadirs.kegiatan as kegiatan',
                'daftar_hadirs.keterangan as keterangan',
                'daftar_hadir_items.status as status',
            ]);

        $nilaiPerSemester = PenilaianNilai::query()
            ->join('semesters', 'penilaian_nilai.semester_id', '=', 'semesters.id')
            ->where('penilaian_nilai.student_no', (int) $anggota->id)
            ->orderByDesc('semesters.tahun')
            ->orderByDesc('semesters.id')
            ->get([
                'semesters.semester as semester',
                'semesters.tahun as tahun',
                'penilaian_nilai.nilai as nilai',
            ]);

        return view('admin.anggota.show', compact('anggota', 'profilOrganisasi', 'riwayatKegiatan', 'nilaiPerSemester', 'anggotaAvatarUrl'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['required', 'date'],
            'kelas' => ['nullable', 'string', 'max:20'],
            'agama' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'email.email' => 'Format email tidak valid.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'password.min' => 'Password minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $anggota = DB::transaction(function () use ($validated) {
            $anggota = Anggota::query()->findOrFail((int) $validated['id']);

            $oldEmail = $anggota->email ? (string) $anggota->email : null;
            $newEmail = isset($validated['email']) && $validated['email'] !== null && $validated['email'] !== ''
                ? (string) $validated['email']
                : null;

            $jabatanToKeep = $anggota->jabatan ?? 'Anggota';

            $tanggalLahir = Carbon::parse($validated['tanggal_lahir'])->toDateString();
            $prefix = Carbon::parse($tanggalLahir)->format('dmy');

            $existingTanggal = $anggota->tanggal_lahir ? Carbon::parse($anggota->tanggal_lahir)->toDateString() : null;
            $nta = ($existingTanggal === $tanggalLahir && str_starts_with((string) $anggota->nta, $prefix))
                ? (string) $anggota->nta
                : $this->generateNtaFromTanggalLahir($tanggalLahir, (int) $anggota->id);

            $anggota->update([
                'nta' => $nta,
                'nama_lengkap' => $validated['nama_lengkap'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'gender' => $validated['gender'],
                'tanggal_lahir' => $tanggalLahir,
                'kelas' => $validated['kelas'] ?? null,
                'agama' => $validated['agama'] ?? null,
                'jabatan' => $jabatanToKeep,
                'email' => $newEmail,
                'no_hp' => $validated['no_hp'] ?? null,
            ]);

            // Sync related user account (by email within same organisasi when possible).
            $user = null;
            if ($oldEmail) {
                $userQuery = User::query()->where('email', $oldEmail);
                if ($anggota->organisasi_id) {
                    $userQuery->where('organisasi_id', (int) $anggota->organisasi_id);
                }
                $user = $userQuery->first();
            }

            if (! $user && $newEmail) {
                $userQuery = User::query()->where('email', $newEmail);
                if ($anggota->organisasi_id) {
                    $userQuery->where('organisasi_id', (int) $anggota->organisasi_id);
                }
                $user = $userQuery->first();
            }

            if ($user) {
                $userPayload = [
                    'name' => $anggota->nama_lengkap,
                    'no_wa' => $anggota->no_hp,
                ];

                if ($newEmail && $newEmail !== $user->email) {
                    $emailInUse = User::query()
                        ->where('email', $newEmail)
                        ->where('id', '!=', (int) $user->id)
                        ->exists();

                    if (! $emailInUse) {
                        $userPayload['email'] = $newEmail;
                    }
                }

                if (! empty($validated['password'])) {
                    $userPayload['password'] = Hash::make((string) $validated['password']);
                }

                $user->update($userPayload);
            }

            return $anggota;
        });

        ActivityLogger::log('updated', 'Update anggota: ' . $anggota->nama_lengkap, $anggota);

        return redirect()
            ->route('adminanggota')
            ->with('success', 'Anggota berhasil diupdate: ' . $validated['nama_lengkap']);
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $anggota = Anggota::query()->findOrFail((int) $validated['id']);
        $name = $anggota->nama_lengkap;
        ActivityLogger::log('deleted', 'Hapus anggota: ' . $name, $anggota);
        $anggota->delete();

        return redirect()
            ->route('adminanggota')
            ->with('success', 'Anggota berhasil dihapus: ' . $name);
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $results = Anggota::query()
            ->where(function ($query) use ($q) {
                $query->where('nta', 'like', "%{$q}%")
                    ->orWhere('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            })
            ->orderBy('nama_lengkap')
            ->limit(10)
            ->get(['id', 'nta', 'nama_lengkap', 'tempat_lahir', 'gender', 'tanggal_lahir', 'kelas', 'agama', 'jabatan', 'email', 'no_hp']);

        return response()->json($results);
    }

    public function downloadTemplate()
    {
        $headers = [
            'nama_lengkap',
            'jenis_kelamin',
            'tanggal_lahir',
            'tempat_lahir',
            'kelas',
            'agama',
            'jabatan',
            'email',
            'no_hp',
            'alamat',
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Anggota');

        $sheet->fromArray($headers, null, 'A1');

        $lastCol = Coordinate::stringFromColumnIndex(count($headers));
        $sheet->getStyle('A1:' . $lastCol . '1')->getFont()->setBold(true);
        $sheet->freezePane('A2');

        for ($i = 1; $i <= count($headers); $i++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'template_anggota.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importExcel(Request $request)
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:xlsx,xls,csv'],
        ]);

        $file = $request->file('file');
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        if (count($rows) < 2) {
            return redirect()
                ->route('adminanggota')
                ->with('success', 'File tidak berisi data untuk diimport.');
        }

        $normalizeHeader = static function ($value): string {
            $value = strtolower(trim((string) $value));
            $value = str_replace([' ', '-'], '_', $value);
            $value = preg_replace('/_+/', '_', $value) ?? $value;
            return trim($value, '_');
        };

        $headerRow = $rows[1] ?? [];
        $rawHeaderMap = [];
        foreach ($headerRow as $col => $header) {
            $key = $normalizeHeader($header);
            if ($key !== '') {
                $rawHeaderMap[$key] = $col;
            }
        }

        $headerAliases = [
            'nama_lengkap' => 'nama_lengkap',
            'nama' => 'nama_lengkap',
            'full_name' => 'nama_lengkap',
            'fullname' => 'nama_lengkap',

            'jenis_kelamin' => 'gender',
            'kelamin' => 'gender',
            'gender' => 'gender',

            'tanggal_lahir' => 'tanggal_lahir',
            'tgl_lahir' => 'tanggal_lahir',
            'tanggal_lhr' => 'tanggal_lahir',
            'birth_date' => 'tanggal_lahir',
        ];

        $headerMap = [];
        foreach ($rawHeaderMap as $key => $col) {
            $canonical = $headerAliases[$key] ?? $key;
            if (! isset($headerMap[$canonical])) {
                $headerMap[$canonical] = $col;
            }
        }

        $requiredHeaders = ['nama_lengkap', 'gender', 'tanggal_lahir'];
        foreach ($requiredHeaders as $requiredHeader) {
            if (! array_key_exists($requiredHeader, $headerMap)) {
                $friendly = match ($requiredHeader) {
                    'nama_lengkap' => 'nama_lengkap',
                    'gender' => 'jenis_kelamin',
                    default => $requiredHeader,
                };

                return back()->withErrors([
                    'file' => 'Kolom wajib tidak ditemukan: ' . $friendly . '. Silakan download template terlebih dahulu.',
                ]);
            }
        }

        $imported = 0;
        $updated = 0;
        $skipped = 0;
        $errorMessages = [];

        DB::beginTransaction();
        try {
            foreach ($rows as $rowIndex => $row) {
                if ($rowIndex === 1) {
                    continue;
                }

                $get = static function (array $row, array $headerMap, string $key) {
                    if (! isset($headerMap[$key])) {
                        return null;
                    }
                    return $row[$headerMap[$key]] ?? null;
                };

                $fullName = trim((string) $get($row, $headerMap, 'nama_lengkap'));
                $genderRaw = trim((string) $get($row, $headerMap, 'gender'));
                $tanggalLahirRaw = $get($row, $headerMap, 'tanggal_lahir');

                if ($fullName === '' && $genderRaw === '' && ($tanggalLahirRaw === null || $tanggalLahirRaw === '')) {
                    // allow completely empty rows at bottom
                    continue;
                }

                if ($fullName === '') {
                    $skipped++;
                    $errorMessages[] = "Baris {$rowIndex}: nama_lengkap wajib diisi.";
                    continue;
                }

                $gender = null;
                $genderLower = strtolower($genderRaw);
                if (in_array($genderLower, ['l', 'laki', 'laki-laki', 'lakilaki', 'male', 'm'], true)) {
                    $gender = 'Laki-laki';
                } elseif (in_array($genderLower, ['p', 'perempuan', 'female', 'f'], true)) {
                    $gender = 'Perempuan';
                } elseif (in_array($genderRaw, ['Laki-laki', 'Perempuan'], true)) {
                    $gender = $genderRaw;
                }

                if ($gender === null) {
                    $skipped++;
                    $errorMessages[] = "Baris {$rowIndex}: gender harus 'Laki-laki' atau 'Perempuan'.";
                    continue;
                }

                $tanggalLahir = null;
                try {
                    if (is_numeric($tanggalLahirRaw)) {
                        $tanggalLahir = ExcelDate::excelToDateTimeObject((float) $tanggalLahirRaw)
                            ->format('Y-m-d');
                    } else {
                        $tanggalLahirRawString = trim((string) $tanggalLahirRaw);
                        if ($tanggalLahirRawString !== '') {
                            $tanggalLahir = Carbon::parse($tanggalLahirRawString)->toDateString();
                        }
                    }
                } catch (\Throwable) {
                    $tanggalLahir = null;
                }

                if (! $tanggalLahir) {
                    $skipped++;
                    $errorMessages[] = "Baris {$rowIndex}: tanggal_lahir tidak valid (format disarankan YYYY-MM-DD).";
                    continue;
                }

                $email = trim((string) $get($row, $headerMap, 'email'));
                if ($email === '') {
                    $email = null;
                }
                if ($email !== null && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $skipped++;
                    $errorMessages[] = "Baris {$rowIndex}: email tidak valid.";
                    continue;
                }

                $payload = [
                    'nama_lengkap' => $fullName,
                    'gender' => $gender,
                    'tanggal_lahir' => $tanggalLahir,
                    'tempat_lahir' => ($tmp = trim((string) $get($row, $headerMap, 'tempat_lahir'))) !== '' ? $tmp : null,
                    'kelas' => ($tmp = trim((string) $get($row, $headerMap, 'kelas'))) !== '' ? $tmp : null,
                    'agama' => ($tmp = trim((string) $get($row, $headerMap, 'agama'))) !== '' ? $tmp : null,
                    'jabatan' => ($tmp = trim((string) $get($row, $headerMap, 'jabatan'))) !== '' ? $tmp : 'Anggota',
                    'email' => $email,
                    'no_hp' => ($tmp = trim((string) $get($row, $headerMap, 'no_hp'))) !== '' ? $tmp : null,
                    'alamat' => ($tmp = trim((string) $get($row, $headerMap, 'alamat'))) !== '' ? $tmp : null,
                ];

                $anggota = null;
                if ($email !== null) {
                    $anggota = Anggota::query()->where('email', $email)->first();
                }

                if ($anggota) {
                    $anggota->update($payload);
                    $updated++;
                } else {
                    if ($email !== null && User::query()->where('email', $email)->exists()) {
                        $skipped++;
                        $errorMessages[] = "Baris {$rowIndex}: email sudah digunakan di user lain.";
                        continue;
                    }

                    $nta = $this->generateNtaFromTanggalLahir($tanggalLahir);
                    $anggota = Anggota::create(array_merge($payload, [
                        'nta' => $nta,
                    ]));
                    $imported++;
                }

                if ($email !== null) {
                    $userQuery = User::query()->where('email', $email);
                    if ($anggota->organisasi_id) {
                        $userQuery->where('organisasi_id', (int) $anggota->organisasi_id);
                    }
                    $existingUser = $userQuery->first();

                    if (! $existingUser) {
                        User::create([
                            'name' => $anggota->nama_lengkap,
                            'email' => $email,
                            'password' => Hash::make((string) $anggota->nta),
                            'role' => 'user',
                            'organisasi_id' => $anggota->organisasi_id,
                            'no_wa' => $anggota->no_hp,
                        ]);
                    }
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $summary = "Import anggota selesai. Baru: {$imported}, update: {$updated}, skip: {$skipped}.";
        if (count($errorMessages) > 0) {
            $preview = array_slice($errorMessages, 0, 3);
            $summary .= ' Contoh error: ' . implode(' | ', $preview);
        }

        ActivityLogger::log('imported', $summary);

        return redirect()
            ->route('adminanggota')
            ->with('success', $summary);
    }

    private function generateNtaFromTanggalLahir(string $tanggalLahir, ?int $excludeId = null): string
    {
        $prefix = Carbon::parse($tanggalLahir)->format('dmy');

        // NTA is globally unique (unique index on anggota.nta), so we must check across
        // all organizations (ignore OrganisasiScope).
        $query = Anggota::withoutGlobalScopes()->where('nta', 'like', $prefix . '%');
        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        $lastNta = (string) ($query->orderByDesc('nta')->value('nta') ?? '');
        $next = 1;
        if ($lastNta !== '' && strlen($lastNta) >= 10) {
            $next = ((int) substr($lastNta, 6, 4)) + 1;
        }

        // Find next available in case of gaps/race conditions
        while (true) {
            $nta = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);

            $existsQuery = Anggota::withoutGlobalScopes()->where('nta', $nta);
            if ($excludeId !== null) {
                $existsQuery->where('id', '!=', $excludeId);
            }

            if (! $existsQuery->exists()) {
                return $nta;
            }

            $next++;
        }
    }
}

