<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\IuranAnggota;
use App\Models\IuranAnggotaItem;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class IuranAnggotaController extends Controller
{
    private function anggotaMembers(string $sort = 'id', string $dir = 'asc', ?int $iuranAnggotaId = null): array
    {
        $allowedSorts = ['id', 'nta', 'nama_lengkap', 'gender', 'email', 'status'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }

        $dir = strtolower($dir) === 'asc' ? 'asc' : 'desc';

        // If sorting by status we need to left join saved items for this iuran to get status values
        if ($sort === 'status' && $iuranAnggotaId !== null) {
            $query = Anggota::query()
                ->leftJoin('iuran_anggota_items as iai', function ($join) use ($iuranAnggotaId) {
                    $join->on('iai.member_no', '=', 'anggota.id')
                        ->where('iai.iuran_anggota_id', '=', $iuranAnggotaId);
                })
                ->select([
                    'anggota.id as id',
                    'anggota.nta as nta',
                    'anggota.nama_lengkap as nama_lengkap',
                    'anggota.gender as gender',
                    'anggota.email as email',
                    'iai.status as status',
                ])
                ->orderBy('iai.status', $dir);
        } else {
            $query = Anggota::query()->orderBy($sort, $dir);
        }

        if ($sort !== 'id' && $sort !== 'status') {
            $query->orderByDesc('id');
        }

        $rows = $query->get();

        return $rows->map(function ($anggota) {
            return [
                'id' => $anggota->id,
                'nta' => $anggota->nta,
                // Keep key as full_name because items snapshot uses full_name.
                'full_name' => $anggota->nama_lengkap,
                'gender' => $anggota->gender,
                'email' => $anggota->email,
                'status' => isset($anggota->status) && $anggota->status !== null ? $anggota->status : 'Belum',
            ];
        })->all();
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('perPage', 10);
        $allowedPerPage = [5, 10, 25, 50];

        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $sort = (string) $request->input('sort', 'id');
        $allowedSorts = ['id', 'tanggal', 'nominal', 'keterangan'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $query = IuranAnggota::query()->orderBy($sort, $dir);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('tanggal', 'like', "%{$search}%")
                    ->orWhere('nominal', 'like', "%{$search}%");
            });
        }

        if ($sort !== 'id') {
            $query->orderByDesc('id');
        }

        $iurans = $query->paginate($perPage)->withQueryString();

        return view('admin.iurananggota.index', compact('iurans', 'sort', 'dir'));
    }

    public function create()
    {
        return view('admin.iurananggota.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        IuranAnggota::create($validated);

        $routeIndex = $request->is('users/*')
            ? 'users.kelola.iurananggota'
            : 'adminiurananggota';

        return redirect()
            ->route($routeIndex)
            ->with('success', 'Iuran anggota berhasil ditambahkan.');
    }

    public function edit(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $iuran = IuranAnggota::query()->findOrFail((int) $validated['id']);

        return view('admin.iurananggota.edit', compact('iuran'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $iuran = IuranAnggota::query()->findOrFail((int) $validated['id']);
        $iuran->update(collect($validated)->except('id')->all());

        $routeIndex = $request->is('users/*')
            ? 'users.kelola.iurananggota'
            : 'adminiurananggota';

        return redirect()
            ->route($routeIndex)
            ->with('success', 'Iuran anggota berhasil diupdate.');
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $iuran = IuranAnggota::query()->findOrFail((int) $validated['id']);
        $label = optional($iuran->tanggal)->format('Y-m-d') ?? ('#' . $iuran->id);
        $iuran->delete();

        $routeIndex = $request->is('users/*')
            ? 'users.kelola.iurananggota'
            : 'adminiurananggota';

        return redirect()
            ->route($routeIndex)
            ->with('success', 'Iuran anggota berhasil dihapus: ' . $label);
    }

    public function detail(Request $request)
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);

        $iuran = IuranAnggota::query()->findOrFail((int) $validated['id']);

        $sort = (string) $request->input('sort', 'id');
        $dir = strtolower((string) $request->input('dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $members = $this->anggotaMembers($sort, $dir, $iuran->id);
        $saved = IuranAnggotaItem::query()
            ->where('iuran_anggota_id', $iuran->id)
            ->get()
            ->keyBy('member_no');

        $totalAnggota = count($members);
        $totalBayar = (int) $saved->where('status', 'Lunas')->count();
        $totalBelum = max(0, $totalAnggota - $totalBayar);
        $totalUang = (float) $iuran->nominal * $totalBayar;

        $members = array_map(function (array $member) use ($saved) {
            $savedRow = $saved->get((int) $member['id']);
            if ($savedRow) {
                $member['status'] = $savedRow->status;
            }
            return $member;
        }, $members);

        return view('admin.iurananggota.detail', compact('iuran', 'members', 'totalBayar', 'totalBelum', 'totalUang', 'sort', 'dir'));
    }

    public function storeDetail(Request $request)
    {
        $validated = $request->validate([
            'iuran_anggota_id' => ['required', 'integer', 'min:1', 'exists:iuran_anggotas,id'],
            'payments_json' => ['required', 'string'],
        ]);

        $iuranAnggotaId = (int) $validated['iuran_anggota_id'];

        // Ensure scoped access (prevent cross-organisasi writes)
        $iuran = IuranAnggota::query()->findOrFail($iuranAnggotaId);

        $decoded = json_decode($validated['payments_json'], true);

        if (! is_array($decoded)) {
            return back()->withErrors(['payments_json' => 'Format iuran anggota tidak valid.'])->withInput();
        }

        $allowedStatuses = ['Lunas', 'Belum'];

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

            IuranAnggotaItem::query()->updateOrCreate(
                [
                    'iuran_anggota_id' => $iuranAnggotaId,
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

        ActivityLogger::log(
            'updated',
            'Update Iuran Anggota (Input Iuran): ' . (optional($iuran->tanggal)->format('Y-m-d') ?? ('#' . $iuran->id)),
            $iuran
        );

        $routeDetail = $request->is('users/*')
            ? 'users.kelola.iurananggota.detail'
            : 'adminiurananggota.detail';

        return redirect()
            ->route($routeDetail, ['id' => $iuranAnggotaId])
            ->with('success', 'Iuran anggota berhasil disimpan.');
    }
}
