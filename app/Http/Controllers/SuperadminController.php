<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SuperadminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users'       => User::count(),
            'total_students'    => User::where('role', 'student')->count(),
            'total_admins'      => User::where('role', 'admin')->count(),
            'total_superadmins' => User::where('role', 'superadmin')->count(),
            'active_users'      => User::where('status', 'active')->count(),
            'suspended_users'   => User::where('status', 'suspended')->count(),
        ];

        $recentUsers = User::latest()
            ->take(6)
            ->get()
            ->map(fn($u) => $this->formatUser($u));

        return view('superadmin.dashboard', compact('stats', 'recentUsers'));
    }

    // ---------------------------------------------------------------
    // Users
    // ---------------------------------------------------------------

    public function usersIndex(Request $request)
    {
        $query = User::latest();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name',  'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->query('role')) {
            if ($role !== 'all') {
                $query->where('role', $role);
            }
        }

        if ($status = $request->query('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        $users = $query->paginate(15)->withQueryString();

        return view('superadmin.users.index', compact('users'));    }

    public function usersShow(int $id)
    {
        $model = User::findOrFail($id);
        return view('superadmin.users.show', ['user' => $this->formatUser($model)]);
    }

    public function usersEdit(int $id)
    {
        $model = User::findOrFail($id);
        return view('superadmin.users.edit', ['user' => $this->formatUser($model)]);
    }

    public function usersUpdate(Request $request, int $id): RedirectResponse
    {
        $model = User::findOrFail($id);

        $validated = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'email'  => ['required', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'phone'  => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(['active', 'suspended'])],
        ]);

        $model->update($validated);

        return redirect()->route('superadmin.users.show', $id)
            ->with('success', 'User "' . $model->name . '" updated successfully.');
    }

    public function usersDestroy(int $id): RedirectResponse
    {
        $model = User::findOrFail($id);

        if ($model->id === auth()->id()) {
            return redirect()->route('superadmin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        $name = $model->name;
        $model->delete();

        return redirect()->route('superadmin.users.index')
            ->with('success', "User \"{$name}\" deleted successfully.");
    }

    // ---------------------------------------------------------------
    // Roles
    // ---------------------------------------------------------------

    public function rolesIndex(Request $request)
    {
        $query = User::latest();

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name',  'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($roleFilter = $request->query('role')) {
            if ($roleFilter !== 'all') {
                $query->where('role', $roleFilter);
            }
        }

        $users = $query->get()->map(fn($u) => $this->formatUser($u));

        return view('superadmin.roles.index', compact('users'));
    }

    public function rolesUpdate(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['student', 'admin', 'superadmin'])],
        ]);

        $model = User::findOrFail($id);

        if ($model->id === auth()->id() && $validated['role'] !== 'superadmin') {
            return redirect()->route('superadmin.roles.index')
                ->with('error', 'You cannot change your own superadmin role.');
        }

        $model->update(['role' => $validated['role']]);

        return redirect()->route('superadmin.roles.index')
            ->with('success', "\"{$model->name}\" is now a " . ucfirst($validated['role']) . '.');
    }

    // ---------------------------------------------------------------
    // Helper
    // ---------------------------------------------------------------

    private function formatUser(User $u): array
    {
        return [
            'id'     => $u->id,
            'name'   => $u->name,
            'email'  => $u->email,
            'phone'  => $u->phone,
            'status' => $u->status ?? 'active',
            'role'   => $u->role ?? 'student',
            'joined' => $u->created_at?->toDateString(),
        ];
    }
}
