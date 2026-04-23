<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use App\Models\Organisasi;
use App\Models\PenilaianNilai;
use App\Models\ProfilOrganisasi;
use App\Models\Semester;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    private function buildSemesterOptions(?int $organisasiId): array
    {
        $query = Semester::withoutGlobalScopes()
            ->leftJoin('organisasi', 'semesters.organisasi_id', '=', 'organisasi.id')
            ->select([
                'semesters.id',
                'semesters.semester',
                'semesters.tahun',
                'semesters.organisasi_id',
                'organisasi.nama as organisasi_nama',
            ])
            ->orderByDesc('semesters.id');

        if ($organisasiId) {
            $query->where('semesters.organisasi_id', $organisasiId);
        }

        $rows = $query->get();

        return $rows->map(function ($row) use ($organisasiId) {
            $label = $row->semester . ' / ' . $row->tahun;
            if ($organisasiId === null) {
                $orgLabel = $row->organisasi_nama ?: '-';
                $label .= ' - ' . $orgLabel;
            }

            return [
                'id' => $row->id,
                'label' => $label,
            ];
        })->all();
    }

    private function buildRekapNilai(?string $semesterId, ?int $organisasiId, ?string $sort = null, ?string $dir = 'asc'): array
    {
        // Only include nilai that still have a matching anggota record
        $query = PenilaianNilai::withoutGlobalScopes()
            ->join('anggota', 'penilaian_nilai.student_no', '=', 'anggota.id')
            ->leftJoin('organisasi', 'penilaian_nilai.organisasi_id', '=', 'organisasi.id')
            ->select([
                'penilaian_nilai.organisasi_id',
                'penilaian_nilai.student_no',
                'penilaian_nilai.full_name',
                'penilaian_nilai.kelas',
                'penilaian_nilai.nilai',
                'anggota.nta as nta',
                'organisasi.nama as organisasi_nama',
            ]);

        if ($organisasiId) {
            $query->where('penilaian_nilai.organisasi_id', $organisasiId);
        }

        if ($semesterId && $semesterId !== 'all') {
            $query->where('penilaian_nilai.semester_id', (int) $semesterId);
        }

        // Apply optional sorting
        $allowedSorts = ['organisasi', 'nta', 'full_name', 'kelas', 'nilai'];
        $sort = $sort ? $sort : null;
        $dir = strtolower((string) $dir) === 'asc' ? 'asc' : 'desc';

        if (in_array($sort, $allowedSorts, true)) {
            switch ($sort) {
                case 'organisasi':
                    $query->orderBy('organisasi.nama', $dir);
                    break;
                case 'nta':
                    $query->orderBy('anggota.nta', $dir);
                    break;
                case 'full_name':
                    $query->orderBy('penilaian_nilai.full_name', $dir);
                    break;
                case 'kelas':
                    $query->orderBy('penilaian_nilai.kelas', $dir);
                    break;
                case 'nilai':
                    $query->orderBy('penilaian_nilai.nilai', $dir);
                    break;
            }
        } else {
            $query->orderBy('penilaian_nilai.organisasi_id')->orderBy('penilaian_nilai.student_no');
        }

        $rows = $query->get();

        $organisasiNames = $rows->isEmpty()
            ? collect()
            : Organisasi::query()
                ->whereIn('id', $rows->pluck('organisasi_id')->filter()->unique())
                ->pluck('nama', 'id');

        return $rows->map(function ($row) use ($organisasiNames) {
            return (object) [
                'organisasi' => $organisasiNames[$row->organisasi_id] ?? '-',
                'nta' => $row->nta ?? '-',
                'student_no' => $row->student_no,
                'full_name' => $row->full_name,
                'kelas' => $row->kelas ?? '-',
                'nilai' => $row->nilai !== null ? (string) $row->nilai : '-',
            ];
        })->all();
    }

    private function resolveLabels(?int $organisasiId, ?string $semesterId): array
    {
        $organisasiLabel = 'Semua Organisasi';
        if ($organisasiId) {
            $organisasi = Organisasi::query()->find($organisasiId);
            if ($organisasi) {
                $organisasiLabel = $organisasi->nama;
            }
        }

        $semesterLabel = 'Semua Semester';
        if ($semesterId && $semesterId !== 'all') {
            $semester = Semester::withoutGlobalScopes()->find((int) $semesterId);
            if ($semester) {
                $semesterLabel = $semester->semester . ' / ' . $semester->tahun;
                if ($organisasiId === null && $semester->organisasi_id) {
                    $org = Organisasi::query()->find((int) $semester->organisasi_id);
                    if ($org) {
                        $semesterLabel .= ' - ' . $org->nama;
                    }
                }
            }
        }

        return [$organisasiLabel, $semesterLabel];
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'organisasi_id' => ['nullable', 'regex:/^(all|\d+)$/'],
            'semester' => ['nullable', 'regex:/^(all|\d+)$/'],
        ]);

        $organisasiIdRaw = $validated['organisasi_id'] ?? null;
        $organisasiId = null;
        if ($organisasiIdRaw && $organisasiIdRaw !== 'all') {
            $organisasiId = (int) $organisasiIdRaw;
            if ($organisasiId <= 0) {
                $organisasiId = null;
            }
        }

        $semester = $validated['semester'] ?? null;
        if ($semester === '') {
            $semester = null;
        }

        $organisasiList = Organisasi::query()->orderBy('nama')->get(['id', 'nama']);
        $semesterOptions = $this->buildSemesterOptions($organisasiId);

        $showResult = $request->has('semester') || $request->has('organisasi_id');
        $sort = (string) $request->input('sort', 'organisasi');
        $dir = strtolower((string) $request->input('dir', 'asc')) === 'asc' ? 'asc' : 'desc';
        $rows = $showResult ? $this->buildRekapNilai($semester, $organisasiId, $sort, $dir) : [];
        $showOrganisasiColumn = $organisasiId === null;

        return view('superadmin.penilaian.index', compact(
            'organisasiList',
            'organisasiId',
            'semesterOptions',
            'semester',
            'showResult',
            'rows',
            'showOrganisasiColumn'
        ));
    }

    public function pdf(Request $request)
    {
        $validated = $request->validate([
            'organisasi_id' => ['nullable', 'regex:/^(all|\d+)$/'],
            'semester' => ['nullable', 'regex:/^(all|\d+)$/'],
        ]);

        $organisasiIdRaw = $validated['organisasi_id'] ?? null;
        $organisasiId = null;
        if ($organisasiIdRaw && $organisasiIdRaw !== 'all') {
            $organisasiId = (int) $organisasiIdRaw;
            if ($organisasiId <= 0) {
                $organisasiId = null;
            }
        }

        $semester = $validated['semester'] ?? null;
        if ($semester === '') {
            $semester = null;
        }

        $rows = $this->buildRekapNilai($semester, $organisasiId);
        [$organisasiLabel, $semesterLabel] = $this->resolveLabels($organisasiId, $semester);
        $showOrganisasiColumn = $organisasiId === null;

        $profilOrganisasi = null;
        if ($organisasiId) {
            $profilOrganisasi = ProfilOrganisasi::withoutGlobalScopes()
                ->where('organisasi_id', $organisasiId)
                ->first();
        }

        $pdf = Pdf::loadView('superadmin.penilaian.pdf', compact(
            'rows',
            'organisasiLabel',
            'semesterLabel',
            'showOrganisasiColumn',
            'profilOrganisasi'
        ));

        return $pdf->stream('rekap-nilai.pdf');
    }
}
