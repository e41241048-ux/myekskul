<?php

namespace App\Http\Controllers\admin;

use Carbon\CarbonInterface;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\DaftarHadir;
use App\Models\DaftarHadirItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DaftarHadirController extends Controller
{
    private function anggotaMembers(): array
    {
        return Anggota::query()
            ->orderBy('id')
            ->get(['id', 'nta', 'full_name', 'gender', 'email'])
            ->map(function (Anggota $anggota) {
                return [
                    'id' => $anggota->id,
                    'nta' => $anggota->nta,
                    'full_name' => $anggota->full_name,
                    'gender' => $anggota->gender,
                    'email' => $anggota->email,
                    'status' => null,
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

        $query = DaftarHadir::query()->orderByDesc('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('kegiatan', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%");
            });
        }

        $daftarHadirs = $query->paginate($perPage)->withQueryString();

        return view('admin.daftarhadir.index', compact('daftarHadirs'));
    }

    private function getRekapData(?string $bulan): array
    {
        $anggotaRows = Anggota::query()
            ->orderBy('id')
            ->get(['id', 'nta', 'full_name', 'gender', 'email']);
        $range = null;

        $query = DaftarHadirItem::query()
            ->join('daftar_hadirs', 'daftar_hadir_items.daftar_hadir_id', '=', 'daftar_hadirs.id');

        if ($bulan && $bulan !== 'all' && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $start = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth()->toDateString();
            $end = Carbon::createFromFormat('Y-m', $bulan)->endOfMonth()->toDateString();
            $query->whereBetween('daftar_hadirs.tanggal', [$start, $end]);
            $range = ['start' => $start, 'end' => $end];
        }

        $rekapByMember = $query
            ->select('daftar_hadir_items.member_no')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN daftar_hadir_items.status = 'Hadir' THEN 1 ELSE 0 END) as hadir")
            ->selectRaw("SUM(CASE WHEN daftar_hadir_items.status = 'Izin' THEN 1 ELSE 0 END) as izin")
            ->selectRaw("SUM(CASE WHEN daftar_hadir_items.status = 'Sakit' THEN 1 ELSE 0 END) as sakit")
            ->selectRaw("SUM(CASE WHEN daftar_hadir_items.status = 'Alfa' THEN 1 ELSE 0 END) as alfa")
            ->selectRaw("SUM(CASE WHEN daftar_hadir_items.status IS NULL OR daftar_hadir_items.status = '' THEN 1 ELSE 0 END) as belum_diisi")
            ->groupBy('daftar_hadir_items.member_no')
            ->get()
            ->keyBy('member_no');
        return ['anggotaRows' => $anggotaRows, 'rekapByMember' => $rekapByMember, 'range' => $range];
    }

    public function rekapIndex(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'regex:/^(all|\d{4}-(0[1-9]|1[0-2]))$/'],
        ]);

        $bulan = isset($validated['bulan']) ? (string) $validated['bulan'] : '';
        $showResult = $request->has('bulan');

        $bulanOptions = DaftarHadir::query()
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan")
            ->distinct()
            ->orderByDesc('bulan')
            ->limit(24)
            ->pluck('bulan')
            ->filter()
            ->values();

        $anggotaRows = collect();

        $rekapByMember = collect();
        $range = null;

        if ($showResult) {
            $rekapData = $this->getRekapData($bulan);
            $anggotaRows = $rekapData['anggotaRows'];
            $rekapByMember = $rekapData['rekapByMember'];
            $range = $rekapData['range'];
        }

        return view('admin.rekapdaftarhadir.index', [
            'bulanOptions' => $bulanOptions,
            'bulan' => $bulan,
            'showResult' => $showResult,
            'range' => $range,
            'anggotaRows' => $anggotaRows,
            'rekapByMember' => $rekapByMember,
        ]);
    }

    public function rekapPdf(Request $request)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'regex:/^(all|\d{4}-(0[1-9]|1[0-2]))$/'],
        ]);

        $bulan = $validated['bulan'] ?? '';
        $rekapData = $this->getRekapData($bulan);

        $pdf = Pdf::loadView('admin.rekapdaftarhadir.pdf', [
            'bulan' => $bulan,
            'range' => $rekapData['range'],
            'anggotaRows' => $rekapData['anggotaRows'],
            'rekapByMember' => $rekapData['rekapByMember'],
        ]);

        $filename = 'rekap-daftar-hadir-' . $bulan . '.pdf';
        return $pdf->download($filename);
    }

    public function create()
    {
        return view('admin.daftarhadir.create');
    }

    public function store(Request $request)
    {   
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kegiatan' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DaftarHadir::create($validated);

        return redirect()
            ->route('admindaftarhadir')
            ->with('success', 'Daftar hadir berhasil ditambahkan.');
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $daftarHadir = DaftarHadir::query()->findOrFail((int) $validated['id']);

        return view('admin.daftarhadir.edit', compact('daftarHadir'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'kegiatan' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $daftarHadir = DaftarHadir::query()->findOrFail((int) $validated['id']);
        $daftarHadir->update($validated);

        return redirect()
            ->route('admindaftarhadir')
            ->with('success', 'Daftar hadir berhasil diupdate.');
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $daftarHadir = DaftarHadir::query()->findOrFail((int) $validated['id']);

        $label = '';
        $rawTanggal = $daftarHadir->tanggal;
        if ($rawTanggal instanceof CarbonInterface) {
            $label = $rawTanggal->format('Y-m-d');
        } elseif ($rawTanggal) {
            $label = (string) $rawTanggal;
        }

        $daftarHadir->delete();

        return redirect()
            ->route('admindaftarhadir')
            ->with('success', 'Daftar hadir berhasil dihapus: ' . $label);
    }

    public function detail(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $daftarHadir = DaftarHadir::query()->findOrFail((int) $validated['id']);

        $members = $this->anggotaMembers();
        $saved = DaftarHadirItem::query()
            ->where('daftar_hadir_id', $daftarHadir->id)
            ->get()
            ->keyBy('member_no');

        $members = array_map(function (array $member) use ($saved) {
            $savedRow = $saved->get((int) $member['id']);
            if ($savedRow) {
                $member['status'] = $savedRow->status;
            }
            return $member;
        }, $members);

        return view('admin.daftarhadir.detail', compact('daftarHadir', 'members'));
    }

    public function storeHadir(Request $request)
    {
        $validated = $request->validate([
            'daftar_hadir_id' => ['required', 'integer', 'min:1', 'exists:daftar_hadirs,id'],
            'attendances_json' => ['required', 'string'],
        ]);

        $daftarHadirId = (int) $validated['daftar_hadir_id'];
        $decoded = json_decode($validated['attendances_json'], true);

        if (! is_array($decoded)) {
            return back()->withErrors(['attendances_json' => 'Format daftar hadir tidak valid.'])->withInput();
        }

        $allowedStatuses = ['Hadir', 'Izin', 'Sakit', 'Alfa'];

        foreach ($decoded as $row) {
            if (! is_array($row)) {
                continue;
            }

            $memberNo = isset($row['id']) ? (int) $row['id'] : null;
            $nta = isset($row['nta']) ? trim((string) $row['nta']) : '';
            $fullName = isset($row['full_name']) ? trim((string) $row['full_name']) : '';
            $gender = isset($row['gender']) ? trim((string) $row['gender']) : '';
            $email = isset($row['email']) ? trim((string) $row['email']) : '';

            $statusRaw = $row['status'] ?? null;
            $status = null;
            if ($statusRaw !== null && $statusRaw !== '') {
                $statusCandidate = trim((string) $statusRaw);
                if (in_array($statusCandidate, $allowedStatuses, true)) {
                    $status = $statusCandidate;
                }
            }

            if (! $memberNo || $fullName === '') {
                continue;
            }

            DaftarHadirItem::query()->updateOrCreate(
                [
                    'daftar_hadir_id' => $daftarHadirId,
                    'member_no' => $memberNo,
                ],
                [
                    'nta' => $nta,
                    'full_name' => $fullName,
                    'gender' => $gender,
                    'email' => $email,
                    'status' => $status,
                ]
            );
        }

        return redirect()
            ->route('admindaftarhadir.detail', ['id' => $daftarHadirId])
            ->with('success', 'Daftar hadir berhasil disimpan.');
    }
}
