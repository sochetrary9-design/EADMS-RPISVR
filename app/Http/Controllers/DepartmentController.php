<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Department;

class DepartmentController extends Controller
{
    /**
     * Enforce admin-only access at the controller level (second layer after route middleware).
     */
    private function authorizeAdmin(): void
    {
        if (Auth::user()?->role?->role_name !== 'admin') {
            abort(403, 'មានតែអ្នកគ្រប់គ្រងប្រព័ន្ធប៉ុណ្ណោះមានសិទ្ធិគ្រប់គ្រងផ្នែក/ការិយាល័យ។ (Admin only)');
        }
    }

    /**
     * Display a listing of the departments/offices.
     */
    public function index()
    {
        $this->authorizeAdmin();

        $departments = Department::withCount(['users as staff_count', 'documents'])->get();
        return view('departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new department.
     */
    public function create()
    {
        $this->authorizeAdmin();
        return view('departments.create');
    }

    /**
     * Store a newly created department in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'department_name' => 'required|string|max:150|unique:departments,department_name',
            'name_en' => 'nullable|string|max:150',
            'code' => 'nullable|string|max:20|unique:departments,code',
            'status' => 'required|in:active,inactive',
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')
            ->with('success', __('បង្កើតផ្នែក/ការិយាល័យថ្មីបានជោគជ័យ (Department created successfully).'));
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit($id)
    {
        $this->authorizeAdmin();
        $department = Department::findOrFail($id);
        return view('departments.edit', compact('department'));
    }

    /**
     * Update the specified department in storage.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();
        $department = Department::findOrFail($id);

        $validated = $request->validate([
            'department_name' => 'required|string|max:150|unique:departments,department_name,' . $department->department_id . ',department_id',
            'name_en' => 'nullable|string|max:150',
            'code' => 'nullable|string|max:20|unique:departments,code,' . $department->department_id . ',department_id',
            'status' => 'required|in:active,inactive',
        ]);

        $department->update($validated);

        return redirect()->route('departments.index')
            ->with('success', __('កែប្រែផ្នែក/ការិយាល័យបានជោគជ័យ (Department updated successfully).'));
    }

    /**
     * Remove the specified department from storage if unreferenced.
     */
    public function destroy($id)
    {
        $this->authorizeAdmin();
        $department = Department::findOrFail($id);

        if ($department->users()->withTrashed()->exists() || $department->documents()->withTrashed()->exists()) {
            return back()->with('error', __('Cannot delete this department because it has assigned users or documents.'));
        }

        try {
            $department->delete();
        } catch (QueryException $e) {
            return back()->with('error', __('Cannot delete this department because it is referenced by other records.'));
        }

        return redirect()->route('departments.index')
            ->with('success', __('Department deleted successfully.'));
    }
}
