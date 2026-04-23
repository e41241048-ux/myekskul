<?php

namespace App\Http\Middleware;

use App\Helpers\MenuKeyHelper;
use App\Models\Anggota;
use App\Models\RoleMenu;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureUserMenuAccess
{
    public function handle(Request $request, Closure $next, string $requiredKey = '')
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $requiredKey = MenuKeyHelper::normalize($requiredKey);
        if ($requiredKey === '') {
            abort(403);
        }

        $email = (string) ($user->email ?? '');
        $organisasiId = (int) ($user->organisasi_id ?? 0);
        if ($email === '' || $organisasiId <= 0) {
            abort(403);
        }

        $anggota = Anggota::withoutGlobalScopes()
            ->where('organisasi_id', $organisasiId)
            ->where('email', $email)
            ->first(['id', 'jabatan']);

        if (! $anggota) {
            abort(403);
        }

        $jabatan = (string) ($anggota->jabatan ?? '');
        $anggotaId = (int) ($anggota->id ?? 0);

        $allowedKeys = RoleMenu::query()
            ->where(function ($q) use ($jabatan, $anggotaId) {
                if ($jabatan !== '') {
                    $q->orWhere('jabatan', $jabatan);
                }
                if ($anggotaId > 0) {
                    $q->orWhere('anggota_id', $anggotaId);
                }
                // Optional global grant for all users
                $q->orWhere('role', 'user');
            })
            ->pluck('menu_key')
            ->map(fn ($k) => (string) $k)
            ->toArray();

        if (! in_array($requiredKey, $allowedKeys, true)) {
            // Support group-style permissions
            $groupToKeys = [
                'dataanggota' => ['anggota', 'pengurus', 'penilaian'],
                'administrasi' => ['bukuinduk', 'bukutamu', 'bukupeminjaman', 'daftarhadir', 'surat', 'inventaris'],
                'keuangan' => ['bukukas', 'iurananggota', 'peminjamankas'],
                'kegiatan' => ['kegiatan'],
            ];

            $grantedViaGroup = false;
            foreach ($groupToKeys as $groupKey => $keys) {
                if (! in_array($groupKey, $allowedKeys, true)) {
                    continue;
                }

                foreach ($keys as $k) {
                    if (MenuKeyHelper::normalize((string) $k) === $requiredKey) {
                        $grantedViaGroup = true;
                        break 2;
                    }
                }
            }

            if (! $grantedViaGroup) {
                abort(403);
            }
        }

        return $next($request);
    }
}
