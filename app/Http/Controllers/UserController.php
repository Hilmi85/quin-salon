<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Support\AdminTable;
use App\Support\QueryString;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        AdminTable::remember($request, 'users');

        $search = AdminTable::search($request);
        $roleId = $request->integer('role_id');

        $users = User::with('role')
            ->when($search, function ($query, string $search): void {
                $query->where(function ($sub) use ($search): void {
                    QueryString::whereLike($sub, 'username', $search);
                    QueryString::whereLike($sub, 'fullname', $search, 'or');
                    QueryString::whereLike($sub, 'email', $search, 'or');
                    QueryString::whereLike($sub, 'phone', $search, 'or');
                });
            })
            ->when($roleId > 0, fn ($query) => $query->where('role_id', $roleId))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        $roles = Role::orderBy('role_name')->get();

        return view('admin.user.index', compact('users', 'roles'));
    }

    public function create(): View
    {
        return view('admin.user.create', [
            'roles' => Role::orderBy('role_name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return AdminTable::redirect($request, 'users.index', [], 'users')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.user.edit', [
            'user' => $user,
            'roles' => Role::orderBy('role_name')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validated($request, $user);

        $targetIsAdmin = $user->role?->role_name === 'admin';
        $newRoleIsAdmin = Role::query()
            ->whereKey($validated['role_id'])
            ->where('role_name', 'admin')
            ->exists();

        // Administrator yang sedang login tidak boleh menurunkan role akunnya
        // sendiri; kesalahan ini langsung mengunci akses panel.
        if ($user->id === Auth::id() && $targetIsAdmin && ! $newRoleIsAdmin) {
            throw ValidationException::withMessages([
                'role_id' => 'Anda tidak dapat menurunkan role akun administrator yang sedang digunakan.',
            ]);
        }

        // Jangan biarkan administrator terakhir kehilangan akses panel.
        if ($targetIsAdmin && ! $newRoleIsAdmin) {
            $anotherAdminExists = User::query()
                ->whereKeyNot($user->id)
                ->whereHas('role', fn ($query) => $query->where('role_name', 'admin'))
                ->exists();

            if (! $anotherAdminExists) {
                throw ValidationException::withMessages([
                    'role_id' => 'Role admin terakhir tidak dapat diturunkan karena akan menghilangkan akses panel administrator.',
                ]);
            }
        }

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        // Perubahan kredensial atau hak akses membatalkan seluruh sesi
        // "ingat saya" yang masih memakai token lama.
        if ($user->wasChanged(['password', 'email', 'role_id'])) {
            $user->forceFill(['remember_token' => Str::random(60)])->save();
        }

        return AdminTable::redirect($request, 'users.index', [], 'users')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return AdminTable::redirect($request, 'users.index', [], 'users')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        // Jangan biarkan administrator terakhir dihapus dan menghilangkan
        // akses panel administrator.
        if ($user->role?->role_name === 'admin') {
            $anotherAdminExists = User::query()
                ->whereKeyNot($user->id)
                ->whereHas('role', fn ($query) => $query->where('role_name', 'admin'))
                ->exists();

            if (! $anotherAdminExists) {
                return AdminTable::redirect($request, 'users.index', [], 'users')->with('error', 'Administrator terakhir tidak dapat dihapus karena akan menghilangkan akses panel administrator.');
            }
        }

        // Rotasi token sebelum soft delete agar cookie "ingat saya" lama
        // tetap tidak berlaku seandainya data pengguna dipulihkan.
        $user->forceFill(['remember_token' => Str::random(60)])->save();
        $user->delete();

        return AdminTable::redirect($request, 'users.index', [], 'users')->with('success', 'User berhasil dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'address' => ['nullable', 'string', 'max:1000'],
            'password' => [$user ? 'nullable' : 'required', Password::defaults(), 'confirmed'],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')->whereNull('deleted_at'),
            ],
        ]);
    }
}
