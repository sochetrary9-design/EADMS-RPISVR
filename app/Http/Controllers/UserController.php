<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\DocumentLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Enforce admin-only access at the controller level.
     * The route already blocks non-admins via role:admin middleware,
     * but this provides an additional server-side guard.
     */
    private function authorizeAdmin(): void
    {
        if (Auth::user()?->role?->role_name !== 'admin') {
            abort(403, 'មានតែអ្នកគ្រប់គ្រងប្រព័ន្ធប៉ុណ្ណោះមានសិទ្ធិគ្រប់គ្រងអ្នកប្រើប្រាស់។ (Admin only)');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = User::with(['role', 'department', 'profile']);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', (int) $request->role_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', (int) $request->department_id);
        }

        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('status', $request->status);
        }

        $users       = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $roles       = Role::orderByRaw("FIELD(role_name, 'admin', 'director', 'deputy_director', 'head_dept', 'admin_staff', 'staff')")->get();
        $departments = Department::orderBy(app()->getLocale() === 'en' ? 'name_en' : 'department_name')->get();

        return view('users.index', compact('users', 'roles', 'departments'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $allowedRoleNames = ['admin', 'director', 'deputy_director', 'head_dept', 'admin_staff', 'staff'];
        if (!$request->filled('role_id') && $request->filled('role')) {
            $request->merge([
                'role_id' => Role::where('role_name', $request->input('role'))->value('role_id'),
            ]);
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'username'      => 'required|string|max:255|unique:users',
            'email'         => 'required|string|email|max:255|unique:users',
            'password'      => 'required|string|min:6',
            'role'          => ['nullable', Rule::in($allowedRoleNames)],
            'role_id'       => ['required', Rule::exists('roles', 'role_id')->whereIn('role_name', $allowedRoleNames)],
            'department_id' => 'nullable|exists:departments,department_id',
            'position'      => 'nullable|string|max:255',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        unset($validated['role']);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['status']   = 'active';

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'បានបង្កើតអ្នកប្រើប្រាស់ថ្មីដោយជោគជ័យ។ (User created successfully)');
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeAdmin();

        $allowedRoleNames = ['admin', 'director', 'deputy_director', 'head_dept', 'admin_staff', 'staff'];
        if (!$request->filled('role_id') && $request->filled('role')) {
            $request->merge([
                'role_id' => Role::where('role_name', $request->input('role'))->value('role_id'),
            ]);
        }

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'username'      => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->user_id, 'user_id')],
            'email'         => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->user_id, 'user_id')],
            'password'      => 'nullable|string|min:6',
            'role'          => ['nullable', Rule::in($allowedRoleNames)],
            'role_id'       => ['required', Rule::exists('roles', 'role_id')->whereIn('role_name', $allowedRoleNames)],
            'department_id' => 'nullable|exists:departments,department_id',
            'position'      => 'nullable|string|max:255',
            'status'        => 'required|in:active,inactive',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        unset($validated['role']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'បានកែប្រែអ្នកប្រើប្រាស់ដោយជោគជ័យ។ (User updated successfully)');
    }

    /**
     * Quickly toggle a user's status between active and inactive.
     */
    public function toggleStatus(Request $request, User $user)
    {
        $this->authorizeAdmin();

        if ((int) Auth::id() === (int) $user->user_id) {
            if ($request->expectsJson()) {
                abort(403, __('Cannot deactivate your own active account.'));
            }

            return back()->with('error', __('Cannot deactivate your own active account.'));
        }

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        DocumentLog::record(
            Auth::id(),
            'UPDATE',
            'user',
            null,
            ($newStatus === 'active' ? 'បានបើកដំណើរការគណនី៖ ' : 'បានបិទដំណើរការគណនី៖ ') . ($user->name ?: $user->email)
        );

        return back()->with(
            'success',
            $newStatus === 'active'
                ? __('User account activated successfully.')
                : __('User account deactivated successfully.')
        );
    }

    public function destroy(User $user)
    {
        $this->authorizeAdmin();

        // Prevent self-deletion
        if ((int) Auth::id() === (int) $user->user_id) {
            return redirect()->route('users.index')
                ->with('error', __('Cannot delete your own active account.'));
        }

        if ($user->documents()->withTrashed()->exists()
            || $user->documentLogs()->exists()
            || $user->uploadedFiles()->exists()
            || $user->statusChanges()->exists()) {
            return redirect()->route('users.index')
                ->with('error', __('Cannot delete this user because they have associated documents, files, or audit history. Deactivate the account instead.'));
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            return redirect()->route('users.index')
                ->with('error', __('Cannot delete this user because it is referenced by existing records.'));
        }

        return redirect()->route('users.index')->with('success', __('User deleted successfully.'));
    }
}
