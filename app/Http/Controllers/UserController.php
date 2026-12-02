<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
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

    public function index()
    {
        $this->authorizeAdmin();

        $users       = User::with(['role', 'department'])->orderBy('created_at', 'desc')->get();
        $roles       = Role::all();
        $departments = Department::orderBy('department_name')->get();

        return view('users.index', compact('users', 'roles', 'departments'));
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'username'      => 'required|string|max:255|unique:users',
            'email'         => 'required|string|email|max:255|unique:users',
            'password'      => 'required|string|min:6',
            'role_id'       => 'required|exists:roles,role_id',
            'department_id' => 'nullable|exists:departments,department_id',
            'position'      => 'nullable|string|max:255',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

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

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'username'      => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->user_id, 'user_id')],
            'email'         => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->user_id, 'user_id')],
            'password'      => 'nullable|string|min:6',
            'role_id'       => 'required|exists:roles,role_id',
            'department_id' => 'nullable|exists:departments,department_id',
            'position'      => 'nullable|string|max:255',
            'status'        => 'required|in:active,inactive',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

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

    public function destroy(User $user)
    {
        $this->authorizeAdmin();

        // Prevent self-deletion
        if (Auth::id() === $user->user_id) {
            return redirect()->route('users.index')
                ->with('error', 'មិនអាចលុបគណនីដែលកំពុងប្រើប្រាស់បានទេ។ (Cannot delete your own account)');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'បានលុបអ្នកប្រើប្រាស់ដោយជោគជ័យ។ (User deleted successfully)');
    }
}
