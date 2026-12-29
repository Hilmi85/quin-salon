<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.role.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.role.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_name' => 'required|string|max:255|unique:roles,role_name',
            'description' => 'nullable|string|max:255',
        ]);

        // Nama role admin dipakai secara persis oleh middleware otorisasi.
        // Tolak variasi huruf/spasi agar tidak ada role lain yang tampak
        // seperti administrator tetapi tidak memiliki akses panel.
        if (strcasecmp(trim($validated['role_name']), 'admin') === 0) {
            throw ValidationException::withMessages([
                'role_name' => 'Nama role "admin" dicadangkan untuk administrator dan tidak dapat dibuat ulang.',
            ]);
        }

        Role::create($validated);

        return redirect()->route('roles.index')->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        return view('admin.role.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'role_name' => 'required|string|max:255|unique:roles,role_name,'.$role->id,
            'description' => 'nullable|string|max:255',
        ]);

        $isAdminRole = strcasecmp(trim((string) $role->role_name), 'admin') === 0;

        // Role admin harus tetap memakai nama kanonis "admin". Perbandingan
        // persis mencegah perubahan menjadi "Admin", " admin ", dan variasi
        // lain yang akan memutus akses seluruh administrator.
        if ($isAdminRole && $validated['role_name'] !== 'admin') {
            return redirect()
                ->route('roles.edit', $role)
                ->withInput()
                ->with('error', 'Nama role admin tidak dapat diubah karena dipakai untuk akses panel administrator.');
        }

        if (! $isAdminRole && strcasecmp(trim($validated['role_name']), 'admin') === 0) {
            throw ValidationException::withMessages([
                'role_name' => 'Nama role "admin" dicadangkan untuk administrator dan tidak dapat digunakan oleh role lain.',
            ]);
        }

        $role->update($validated);

        return redirect()->route('roles.index')->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        if (strcasecmp($role->role_name, 'admin') === 0) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'Role admin tidak dapat dihapus.');
        }

        // Pengguna yang sudah di-soft-delete tetap merujuk role_id ini dan
        // dapat dipulihkan, jadi role tidak boleh dihapus selama masih dipakai.
        if ($role->users()->withTrashed()->exists()) {
            return redirect()
                ->route('roles.index')
                ->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh pengguna.');
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
    }
}
