<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AdministrativeRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        // Get all users with their roles
        $users = User::with('roles')->paginate(10);

        return view('super-admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();

        return view('super-admin.users.create', compact('roles'));
    }

    public function show(User $user)
    {
        return redirect()->route('super-admin.users.edit', $user);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('super-admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();

        return view('super-admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'exists:roles,name'],
        ]);

        $updated = DB::transaction(function () use ($request, $user): bool {
            $lockedUser = $this->lockedUser($user);
            if ($this->hasProtectedSuperAdminRole($lockedUser) && ! $this->isProtectedSuperAdminRole($request->role)) {
                return false;
            }

            $lockedUser->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            if ($request->filled('password')) {
                $request->validate([
                    'password' => ['confirmed', Rules\Password::defaults()],
                ]);
                $lockedUser->update([
                    'password' => Hash::make($request->password),
                ]);
            }

            $lockedUser->syncRoles([$request->role]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Super Admin roles cannot be removed here.');
        }

        return redirect()->route('super-admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $deleted = DB::transaction(function () use ($user): bool {
            $lockedUser = $this->lockedUser($user);
            if ($this->hasProtectedSuperAdminRole($lockedUser)) {
                return false;
            }

            $lockedUser->delete();

            return true;
        });

        if (! $deleted) {
            return back()->with('error', 'Super Admin accounts cannot be deleted here.');
        }

        return back()->with('success', 'User deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:users,id'],
        ]);

        $ids = array_map('intval', $validated['ids']);
        [$deleted, $skipped] = DB::transaction(function () use ($ids): array {
            $users = User::query()->whereIn('id', $ids)->lockForUpdate()->get();
            $deleted = 0;
            $skipped = 0;

            foreach ($users as $user) {
                $lockedUser = $this->lockedUser($user);
                if ($this->hasProtectedSuperAdminRole($lockedUser)) {
                    $skipped++;

                    continue;
                }

                $lockedUser->delete();
                $deleted++;
            }

            return [$deleted, $skipped];
        });

        if ($deleted === 0) {
            return back()->with('error', 'No users were deleted - Super Admin accounts cannot be deleted here.');
        }

        $message = $deleted.' user(s) deleted successfully.';
        if ($skipped > 0) {
            $message .= ' ('.$skipped.' skipped: Super Admin accounts.)';
        }

        return back()->with('success', $message);
    }

    public function toggleStatus(User $user)
    {
        $status = DB::transaction(function () use ($user): ?string {
            $lockedUser = $this->lockedUser($user);
            if ($this->hasProtectedSuperAdminRole($lockedUser)) {
                return null;
            }

            $lockedUser->is_active = ! $lockedUser->is_active;
            $lockedUser->save();

            return $lockedUser->is_active ? 'activated' : 'blocked';
        });

        if ($status === null) {
            return back()->with('error', 'Cannot block a Super Admin.');
        }

        return back()->with('success', "User has been {$status}.");
    }

    private function hasProtectedSuperAdminRole(User $user): bool
    {
        return $user->roles->contains(fn ($role) => $this->isProtectedSuperAdminRole($role->name));
    }

    private function lockedUser(User $user): User
    {
        $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());
        $roles = $lockedUser->roles()->lockForUpdate()->get();

        return $lockedUser->setRelation('roles', $roles);
    }

    private function isProtectedSuperAdminRole(string $role): bool
    {
        return AdministrativeRole::isSuperAdmin($role);
    }
}
