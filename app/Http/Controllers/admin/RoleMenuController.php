<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\RoleMenu;
use App\Models\Anggota;
use Illuminate\Http\Request;

class RoleMenuController extends Controller
{
    public function index()
    {
        $roles = RoleMenu::query()->with('anggota')->orderByDesc('id')->get();

        return view('admin.hak-akses.index', compact('roles'));
    }

    public function create()
    {
        $anggota = Anggota::query()->orderBy('nama_lengkap')->get();

        // Opsi jabatan berdasarkan validasi di PengurusController
        $jabatanOptions = ['Ketua', 'Bendahara', 'Sekretaris'];

        // Ambil semua menu keys yang tersedia dari MenuHelper agar form menunjukkan semua fitur
        $menuKeyOptions = [];
        try {
            $menuGroups = \App\Helpers\MenuHelper::getAdminNavItems();
            foreach ($menuGroups as $group) {
                if (!empty($group['key'])) {
                    $menuKeyOptions[] = \App\Helpers\MenuKeyHelper::normalize($group['key']);
                }
                if (!empty($group['subItems']) && is_array($group['subItems'])) {
                    foreach ($group['subItems'] as $sub) {
                        if (!empty($sub['key'])) {
                            $menuKeyOptions[] = \App\Helpers\MenuKeyHelper::normalize($sub['key']);
                        } elseif (!empty($sub['name'])) {
                            $menuKeyOptions[] = \App\Helpers\MenuKeyHelper::normalize($sub['name']);
                        }
                    }
                }
            }
            // remove rekap items as requested
            $menuKeyOptions = array_values(array_unique(array_filter($menuKeyOptions, fn($k) => stripos($k, 'rekap') === false)));
        } catch (\Throwable $e) {
            // Fallback ke daftar ringkas jika helper gagal
            $menuKeyOptions = [
                'rekap.kegiatan',
                'rekap.nilai',
                'rekap.daftarhadir',
            ];
        }

        return view('admin.hak-akses.create', compact('anggota', 'jabatanOptions', 'menuKeyOptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'role' => ['nullable', 'string', 'max:30'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'menu_key' => ['required', 'array'],
            'menu_key.*' => ['string', 'max:100'],
            'anggota_id' => ['nullable', 'integer'],
        ]);

        // If anggota_id provided (legacy), keep behavior: create per anggota for each menu key
        if (!empty($data['anggota_id'])) {
            foreach ($data['menu_key'] as $menuKey) {
                $key = \App\Helpers\MenuKeyHelper::normalize($menuKey);
                RoleMenu::updateOrCreate(
                    [
                        'menu_key' => $key,
                        'anggota_id' => $data['anggota_id'],
                    ],
                    [
                        'role' => $data['role'] ?? null,
                        'jabatan' => $data['jabatan'] ?? null,
                    ]
                );
            }
        } else {
            // Create/update entries per selected menu for the given jabatan/role
            foreach ($data['menu_key'] as $menuKey) {
                $key = \App\Helpers\MenuKeyHelper::normalize($menuKey);
                RoleMenu::updateOrCreate(
                    [
                        'role' => $data['role'] ?? null,
                        'jabatan' => $data['jabatan'] ?? null,
                        'menu_key' => $key,
                    ],
                    ['anggota_id' => null]
                );
            }
        }

        return redirect()->route('admin.hak-akses.index')->with('success', 'Hak akses tersimpan');
    }

    public function edit(Request $request)
    {
        $id = (int) $request->query('id');
        $role = RoleMenu::query()->where('id', $id)->firstOrFail();

        $anggota = Anggota::query()->orderBy('nama_lengkap')->get();
        $jabatanOptions = ['Ketua', 'Bendahara', 'Sekretaris'];

        $menuKeyOptions = [];
        try {
            $menuGroups = \App\Helpers\MenuHelper::getAdminNavItems();
            foreach ($menuGroups as $group) {
                if (!empty($group['key'])) {
                    $menuKeyOptions[] = \App\Helpers\MenuKeyHelper::normalize($group['key']);
                }
                if (!empty($group['subItems']) && is_array($group['subItems'])) {
                    foreach ($group['subItems'] as $sub) {
                        if (!empty($sub['key'])) {
                            $menuKeyOptions[] = \App\Helpers\MenuKeyHelper::normalize($sub['key']);
                        }
                    }
                }
            }
            // remove rekap items as requested
            $menuKeyOptions = array_values(array_unique(array_filter($menuKeyOptions, fn($k) => stripos($k, 'rekap') === false)));
        } catch (\Throwable $e) {
            $menuKeyOptions = [
                'rekap.kegiatan',
                'rekap.nilai',
                'rekap.daftarhadir',
            ];
        }

        return view('admin.hak-akses.edit', compact('role', 'anggota', 'jabatanOptions', 'menuKeyOptions'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'integer'],
            'role' => ['nullable', 'string', 'max:30'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'menu_key' => ['required', 'array'],
            'menu_key.*' => ['string', 'max:100'],
        ]);

        $id = (int) $data['id'];

        // Remove existing entries for this id's role/jabatan/menu_key combination, then recreate
        // Here we will delete entries that match the same role/jabatan and replace with selected menus
        $existing = RoleMenu::query()->where('id', $id)->first();
        if (!$existing) {
            return redirect()->route('admin.hak-akses.index')->with('error', 'Hak akses tidak ditemukan');
        }

        // If the entry belongs to an anggota, update hanya anggota specific entries
        if ($existing->anggota_id) {
            // delete current anggota/menu_key entries for this anggota
            RoleMenu::query()->where('anggota_id', $existing->anggota_id)->whereIn('menu_key', $menuKeys = $existing->menu_key ? [$existing->menu_key] : [])->delete();
            foreach ($data['menu_key'] as $menuKey) {
                RoleMenu::updateOrCreate([
                    'menu_key' => $menuKey,
                    'anggota_id' => $existing->anggota_id,
                ], [
                    'role' => $data['role'] ?? null,
                    'jabatan' => $data['jabatan'] ?? null,
                ]);
            }
        } else {
            // For role/jabatan based entries: remove entries with same role & jabatan and recreate
            RoleMenu::query()->where('role', $existing->role)->where('jabatan', $existing->jabatan)->delete();
            foreach ($data['menu_key'] as $menuKey) {
                RoleMenu::updateOrCreate([
                    'role' => $data['role'] ?? null,
                    'jabatan' => $data['jabatan'] ?? null,
                    'menu_key' => $menuKey,
                ], ['anggota_id' => null]);
            }
        }

        return redirect()->route('admin.hak-akses.index')->with('success', 'Hak akses diperbarui');
    }

    public function destroy(Request $request)
    {
        $id = (int) $request->input('id');
        RoleMenu::query()->where('id', $id)->delete();
        return redirect()->route('admin.hak-akses.index')->with('success', 'Hak akses dihapus');
    }
}
