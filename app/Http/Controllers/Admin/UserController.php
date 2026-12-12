<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()->orderBy('name')->paginate(25);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', [
            'user' => new User(['role' => UserRole::Editor, 'is_active' => true]),
            'roles' => UserRole::cases(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('manage-users');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')],
            'role' => ['required', Rule::enum(UserRole::class)],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->mixedCase()->numbers()->symbols()],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'is_active' => $request->boolean('is_active', true),
            'must_change_password' => true,
        ]);
        AuditLog::record('created', $user, 'Created admin user');

        return redirect()->route('admin.users.index')->with('status', 'User created. Share the temporary password securely; they must change it on first login.');
    }

    public function edit(User $user)
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => UserRole::cases(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('manage-users');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::enum(UserRole::class)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($user->isSuperAdmin() && ($data['role'] !== UserRole::SuperAdmin->value || ! $request->boolean('is_active')) && $this->activeSuperAdmins() <= 1) {
            return back()->withErrors(['role' => 'You cannot remove the last active super admin.']);
        }

        if ($user->is(auth()->user()) && $data['role'] !== UserRole::SuperAdmin->value) {
            return back()->withErrors(['role' => 'You cannot remove your own super-admin role.']);
        }

        $user->update([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active'),
        ]);
        AuditLog::record('updated', $user, 'Updated admin user');

        return redirect()->route('admin.users.index')->with('status', 'User updated.');
    }

    public function resetPassword(User $user)
    {
        $this->authorize('manage-users');
        $password = Str::password(16, symbols: true);
        $user->forceFill([
            'password' => Hash::make($password),
            'must_change_password' => true,
        ])->save();
        AuditLog::record('password_reset', $user, 'Reset password for '.$user->email);

        return back()->with('status', 'Temporary password for '.$user->email.': '.$password.' — share it securely; the user must change it on first login.');
    }

    public function destroy(User $user)
    {
        $this->authorize('manage-users');

        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }
        if ($user->isSuperAdmin() && $this->activeSuperAdmins() <= 1) {
            return back()->withErrors(['user' => 'You cannot delete the last active super admin.']);
        }

        $user->delete();
        AuditLog::record('deleted', $user, 'Deleted admin user');

        return redirect()->route('admin.users.index')->with('status', 'User deleted.');
    }

    protected function activeSuperAdmins(): int
    {
        return User::query()->where('role', UserRole::SuperAdmin)->where('is_active', true)->count();
    }
}
