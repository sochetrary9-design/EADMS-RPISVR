<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DocumentCategory;

class CategoryController extends Controller
{
    /**
     * Enforce admin-only access at the controller level (second layer after route middleware).
     */
    private function authorizeAdmin(): void
    {
        if (Auth::user()?->role?->role_name !== 'admin') {
            abort(403, 'មានតែអ្នកគ្រប់គ្រងប្រព័ន្ធប៉ុណ្ណោះមានសិទ្ធិគ្រប់គ្រងប្រភេទឯកសារ។ (Admin only)');
        }
    }

    /**
     * Display a listing of the document categories.
     */
    public function index()
    {
        $this->authorizeAdmin();

        $categories = DocumentCategory::withCount('documents')->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new document category.
     */
    public function create()
    {
        $this->authorizeAdmin();
        $existingCategories = DocumentCategory::orderBy('code')->orderBy('category_name')->get(['category_id', 'category_name', 'name_en', 'code', 'color']);
        return view('categories.create', compact('existingCategories'));
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'category_name' => 'required|string|max:120|unique:document_categories,category_name',
            'name_en' => 'nullable|string|max:120',
            'code' => 'nullable|string|max:20|unique:document_categories,code',
            'color' => 'nullable|string|max:7',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        DocumentCategory::create($validated);

        return redirect()->route('categories.index')
            ->with('success', __('បង្កើតប្រភេទឯកសារថ្មីបានជោគជ័យ (Category created successfully).'));
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit($id)
    {
        $this->authorizeAdmin();
        $category           = DocumentCategory::findOrFail($id);
        $existingCategories = DocumentCategory::where('category_id', '!=', $category->category_id)
            ->orderBy('code')
            ->orderBy('category_name')
            ->get(['category_id', 'category_name', 'name_en', 'code', 'color']);
        return view('categories.edit', compact('category', 'existingCategories'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();
        $category = DocumentCategory::findOrFail($id);

        $validated = $request->validate([
            'category_name' => 'required|string|max:120|unique:document_categories,category_name,' . $category->category_id . ',category_id',
            'name_en' => 'nullable|string|max:120',
            'code' => 'nullable|string|max:20|unique:document_categories,code,' . $category->category_id . ',category_id',
            'color' => 'nullable|string|max:7',
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', __('កែប្រែប្រភេទឯកសារបានជោគជ័យ (Category updated successfully).'));
    }

    /**
     * Remove the specified category from storage if unreferenced.
     */
    public function destroy($id)
    {
        $this->authorizeAdmin();
        $category = DocumentCategory::findOrFail($id);

        if ($category->documents()->withTrashed()->exists()) {
            return back()->with('error', __('Cannot delete this category because it is linked to existing documents.'));
        }

        try {
            $category->delete();
        } catch (QueryException $e) {
            return back()->with('error', __('Cannot delete this category because it is referenced by other records.'));
        }

        return redirect()->route('categories.index')
            ->with('success', __('Category deleted successfully.'));
    }
}
