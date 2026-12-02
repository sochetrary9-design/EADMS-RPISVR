<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\Department;
use App\Models\DocumentLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource (Staff Directory).
     */
    public function index(Request $request)
    {
        $query = User::with(['role', 'department', 'profile'])
            ->whereHas('profile'); // Only show users who have a profile set up in the directory

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhereHas('profile', function($pq) use ($search) {
                      $pq->where('employee_id', 'LIKE', "%{$search}%");
                  });
            });
        }

        if ($request->filled('department_id')) {
            $query->where('users.department_id', $request->input('department_id'));
        }

        $users = $query->paginate(24)->withQueryString();
        $departments = Department::orderBy('department_name')->get();

        return view('profiles.index', compact('users', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // For admin to create a profile for a user who doesn't have one
        $usersWithoutProfile = User::doesntHave('profile')->orderBy('name')->get();
        if ($usersWithoutProfile->isEmpty()) {
            return redirect()->route('profiles.index')->with('warning', 'អ្នកប្រើប្រាស់ទាំងអស់មានប្រវត្តិរូបរួចហើយ។ (All users already have profiles)');
        }
        return view('profiles.create', compact('usersWithoutProfile'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id'         => 'required|exists:users,user_id|unique:user_profiles,user_id',
            'employee_id'     => 'required|string|max:50|unique:user_profiles,employee_id',
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string|max:500',
            'date_of_birth'   => 'nullable|date',
            'gender'          => ['required', Rule::in(['Male', 'Female'])],
            'highest_degree'  => 'nullable|string|max:100',
            'specialization'  => 'nullable|string|max:150',
            'employment_type' => ['required', Rule::in(['មន្ត្រីរាជការ', 'គ្រូកិច្ចសន្យា', 'បុគ្គលិកអចិន្ត្រៃយ៍'])],
            'join_date'       => 'nullable|date',
            'avatar'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv_file'         => 'nullable|mimes:pdf|max:5120',
        ]);

        $profile = new UserProfile($request->except(['avatar', 'cv_file']));

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $profile->avatar = $path;
            
            // Also update the User model avatar for consistency in top nav
            $user = User::find($request->user_id);
            $user->avatar = $path;
            $user->save();
        }

        if ($request->hasFile('cv_file')) {
            $path = $request->file('cv_file')->store('cvs', 'public');
            $profile->cv_file = $path;
        }

        $profile->save();

        DocumentLog::record(Auth::id(), 'CREATE', 'user_profile', null, 'បានបង្កើតប្រវត្តិរូបមន្ត្រី/គ្រូ អត្តលេខ៖ ' . $profile->employee_id);

        return redirect()->route('profiles.show', $profile->user_id)->with('success', 'ប្រវត្តិរូបត្រូវបានបង្កើតដោយជោគជ័យ។');
    }

    /**
     * Display the specified resource.
     * Note: We use user_id as the route parameter to find the profile.
     */
    public function show($id)
    {
        $user = User::with(['role', 'department', 'profile'])->findOrFail($id);
        
        if (!$user->profile) {
            return redirect()->route('profiles.create')->with('info', 'សូមបង្កើតប្រវត្តិរូបសម្រាប់មន្ត្រីនេះសិន។');
        }

        return view('profiles.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::with('profile')->findOrFail($id);
        
        if (!$user->profile) {
            return redirect()->route('profiles.create')->with('info', 'សូមបង្កើតប្រវត្តិរូបសម្រាប់មន្ត្រីនេះសិន។');
        }

        return view('profiles.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $profile = $user->profile;

        $request->validate([
            'employee_id'     => ['required', 'string', 'max:50', Rule::unique('user_profiles')->ignore($profile->profile_id, 'profile_id')],
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string|max:500',
            'date_of_birth'   => 'nullable|date',
            'gender'          => ['required', Rule::in(['Male', 'Female'])],
            'highest_degree'  => 'nullable|string|max:100',
            'specialization'  => 'nullable|string|max:150',
            'employment_type' => ['required', Rule::in(['មន្ត្រីរាជការ', 'គ្រូកិច្ចសន្យា', 'បុគ្គលិកអចិន្ត្រៃយ៍'])],
            'join_date'       => 'nullable|date',
            'avatar'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv_file'         => 'nullable|mimes:pdf|max:5120',
        ]);

        $profile->fill($request->except(['avatar', 'cv_file']));

        if ($request->hasFile('avatar')) {
            if ($profile->avatar) Storage::disk('public')->delete($profile->avatar);
            $path = $request->file('avatar')->store('avatars', 'public');
            $profile->avatar = $path;
            
            $user->avatar = $path;
            $user->save();
        }

        if ($request->hasFile('cv_file')) {
            if ($profile->cv_file) Storage::disk('public')->delete($profile->cv_file);
            $path = $request->file('cv_file')->store('cvs', 'public');
            $profile->cv_file = $path;
        }

        $profile->save();

        DocumentLog::record(Auth::id(), 'UPDATE', 'user_profile', null, 'បានកែប្រែប្រវត្តិរូបមន្ត្រី/គ្រូ អត្តលេខ៖ ' . $profile->employee_id);

        return redirect()->route('profiles.show', $user->user_id)->with('success', 'ប្រវត្តិរូបត្រូវបានកែប្រែដោយជោគជ័យ។');
    }
}
