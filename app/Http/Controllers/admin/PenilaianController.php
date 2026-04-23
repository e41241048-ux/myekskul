<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\PenilaianNilai;
use App\Models\Semester;
use App\Support\OrganisasiContext;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenilaianController extends Controller
{
    private function anggotaStudents(): array
    {
        return Anggota::query()
            ->orderBy('id')
            ->get(['id', 'nama_lengkap', 'kelas', 'gender'])
            ->map(function (Anggota $anggota) {
                return [
                    'id' => $anggota->id,
                    'fullName' => $anggota->nama_lengkap,
                    'kelas' => $anggota->kelas ?? '-',
                    'gender' => $anggota->gender,
                    'nilai' => '',
                ];
            })
            ->all();
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $query = Semester::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('semester', 'like', "%{$search}%")
                    ->orWhere('tahun', 'like', "%{$search}%");
            });
        }

        $semesters = $query->paginate($perPage)->withQueryString();

        return view('admin.penilaian.index', compact('semesters'));
    }

    public function create()
    {
        return view('admin.penilaian.create');
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $semester = Semester::query()->findOrFail((int) $validated['id']);

        return view('admin.penilaian.edit', compact('semester'));
    }   

    public function detail(Request $request)
    {
        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'min:1'],
        ]);

        $semester = null;
        if (! empty($validated['id'])) {
            $semester = Semester::query()->find((int) $validated['id']);
        }

        $students = $this->anggotaStudents();
        if ($semester) {
            $saved = PenilaianNilai::query()
                ->where('semester_id', $semester->id)
                ->get()
                ->keyBy('student_no');

            $students = array_map(function (array $student) use ($saved) {
                $savedRow = $saved->get((int) $student['id']);
                if ($savedRow) {
                    $student['nilai'] = $savedRow->nilai;
                }
                return $student;
            }, $students);
        }

        return view('admin.penilaian.detail', compact('semester', 'students'));
    }

    public function storeNilai(Request $request)
    {
        $validated = $request->validate([
            'semester_id' => ['required', 'integer', 'min:1', 'exists:semesters,id'],
            'scores_json' => ['required', 'string'],
        ]);

        $semesterId = (int) $validated['semester_id'];
        $decoded = json_decode($validated['scores_json'], true);

        if (! is_array($decoded)) {
            return back()->withErrors(['scores_json' => 'Format nilai tidak valid.'])->withInput();
        }

        foreach ($decoded as $row) {
            if (! is_array($row)) {
                continue;
            }

            $studentNo = isset($row['id']) ? (int) $row['id'] : null;
            $fullName = isset($row['fullName']) ? trim((string) $row['fullName']) : '';
            $kelas = isset($row['kelas']) ? trim((string) $row['kelas']) : '';
            $gender = isset($row['gender']) ? trim((string) $row['gender']) : '';

            $nilaiRaw = $row['nilai'] ?? null;
            $nilai = null;
            if ($nilaiRaw !== null && $nilaiRaw !== '') {
                if (is_numeric($nilaiRaw)) {
                    $nilai = (int) $nilaiRaw;
                }
            }

            if (! $studentNo || $fullName === '') {
                continue;
            }

            if ($nilai !== null && ($nilai < 0 || $nilai > 100)) {
                return back()->withErrors(['scores_json' => 'Nilai harus 0-100.'])->withInput();
            }

            PenilaianNilai::query()->updateOrCreate(
                [
                    'semester_id' => $semesterId,
                    'student_no' => $studentNo,
                ],
                [
                    'full_name' => $fullName,
                    'kelas' => $kelas,
                    'gender' => $gender,
                    'nilai' => $nilai,
                ]
            );
        }

        return redirect()
            ->route('adminpenilaian.detail', ['id' => $semesterId])
            ->with('success', 'Nilai berhasil disimpan.');
    }

    public function store(Request $request)
    {   
        $organisasiId = OrganisasiContext::activeOrganisasiId();
        $validated = $request->validate([
            'semester' => [
                'required',
                'in:Ganjil,Genap',
                Rule::unique('semesters')->where(function ($query) use ($request, $organisasiId) {
                    $query->where('tahun', (int) $request->input('tahun'));
                    if ($organisasiId) {
                        $query->where('organisasi_id', $organisasiId);
                    }
                    return $query;
                }),
            ],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
        ], [
            'semester.unique' => 'Semester dan tahun sudah terdaftar.',
        ]);

        Semester::create($validated);

        return redirect()
            ->route('adminpenilaian')
            ->with('success', 'Semester berhasil ditambahkan: ' . $validated['semester'] . ' / ' . $validated['tahun']);
    }

    public function update(Request $request)
    {
        $organisasiId = OrganisasiContext::activeOrganisasiId();
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'semester' => [
                'required',
                'in:Ganjil,Genap',
                Rule::unique('semesters')
                    ->where(function ($query) use ($request, $organisasiId) {
                        $query->where('tahun', (int) $request->input('tahun'));
                        if ($organisasiId) {
                            $query->where('organisasi_id', $organisasiId);
                        }
                        return $query;
                    })
                    ->ignore((int) $request->input('id')),
            ],
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
        ], [
            'semester.unique' => 'Semester dan tahun sudah terdaftar.',
        ]);

        $semester = Semester::query()->findOrFail((int) $validated['id']);
        $semester->update($validated);

        return redirect()
            ->route('adminpenilaian')
            ->with('success', 'Semester berhasil diupdate: ' . $validated['semester'] . ' / ' . $validated['tahun']);
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $semester = Semester::query()->findOrFail((int) $validated['id']);
        $label = $semester->semester . ' / ' . $semester->tahun;
        $semester->delete();

        return redirect()
            ->route('adminpenilaian')
            ->with('success', 'Semester berhasil dihapus: ' . $label);
    }

    // Rekap nilai (admin)
    private function buildRekapNilai(?string $semesterId): array
    {
        // Use inner join so only nilai with existing anggota are included
        $query = PenilaianNilai::query()
            ->join('anggota', 'penilaian_nilai.student_no', '=', 'anggota.id')
            ->select([
                'penilaian_nilai.student_no',
                'penilaian_nilai.full_name',
                'penilaian_nilai.kelas',
                'penilaian_nilai.nilai',
                'anggota.nta as nta',
            ]);

        if ($semesterId && $semesterId !== 'all') {
            $query->where('penilaian_nilai.semester_id', (int) $semesterId);
        }

        $rows = $query->orderBy('penilaian_nilai.student_no')->get();

        return $rows->map(function ($r) {
            return (object) [
                'nta' => $r->nta ?? '-',
                'student_no' => $r->student_no,
                'full_name' => $r->full_name,
                'kelas' => $r->kelas ?? '-',
                'nilai' => $r->nilai !== null ? (string) $r->nilai : '-',
            ];
        })->all();
    }

    public function rekapIndex(Request $request)
    {
        $validated = $request->validate([
            'semester' => ['nullable', 'regex:/^(all|\d+)$/'],
        ]);

        $semester = $validated['semester'] ?? null;
        $semesters = Semester::query()->orderByDesc('id')->get();
        $semesterOptions = $semesters->map(function ($s) { return ['id' => $s->id, 'label' => $s->semester . ' / ' . $s->tahun]; })->all();

        $showResult = $request->has('semester');
        $rows = [];
        if ($showResult) {
            $rows = $this->buildRekapNilai($semester);
        }

        return view('admin.rekapnilai.index', compact('semesterOptions', 'semester', 'showResult', 'rows'));
    }

    public function rekapPdf(Request $request)
    {
        $validated = $request->validate([
            'semester' => ['nullable', 'regex:/^(all|\d+)$/'],
        ]);

        $semester = $validated['semester'] ?? null;
        $rows = $this->buildRekapNilai($semester);

        $semesterLabel = 'Semua Semester';
        if ($semester && $semester !== 'all') {
            $s = Semester::query()->find((int) $semester);
            if ($s) {
                $semesterLabel = $s->semester . ' / ' . $s->tahun;
            }
        }

        $pdf = Pdf::loadView('admin.rekapnilai.pdf', compact('rows', 'semesterLabel'));
        return $pdf->stream('rekap-nilai.pdf');
    }
}
