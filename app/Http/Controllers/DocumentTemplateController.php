<?php

namespace App\Http\Controllers;

use App\Models\DocumentCategory;
use App\Models\DocumentTemplate;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentTemplateController extends Controller
{
    /**
     * Enforce admin-only access for template management actions.
     */
    private function authorizeAdmin(): void
    {
        if (Auth::user()?->role?->role_name !== 'admin') {
            abort(403, __('Only system administrators can manage document templates.'));
        }
    }

    /**
     * Resolve template disk ('local' private preferred, 'public' legacy fallback).
     */
    private function resolveDisk(string $path): ?string
    {
        if (Storage::disk('local')->exists($path)) {
            return 'local';
        }
        if (Storage::disk('public')->exists($path)) {
            return 'public';
        }
        return null;
    }

    /**
     * Display grouped & searchable Document Templates with category tabs.
     */
    public function index()
    {
        $this->authorizeAdmin();

        $templates = DocumentTemplate::with('category')
            ->orderBy('title')
            ->get();

        $studioRegistry = collect(config('document_studio', []))
            ->filter(fn ($entry) => is_array($entry) && !empty($entry['route']) && Route::has($entry['route']))
            ->all();

        // Build ordered category tabs/sections containing at least 1 template
        $categoriesById = $templates
            ->filter(fn ($t) => $t->category !== null)
            ->groupBy('category_id')
            ->map(function ($items) {
                $cat = $items->first()->category;
                return [
                    'key'     => 'cat-' . $cat->category_id,
                    'id'      => $cat->category_id,
                    'name_km' => $cat->category_name,
                    'name_en' => $cat->name_en ?: $cat->category_name,
                    'color'   => $cat->color ?: '#0d9488',
                    'count'   => $items->count(),
                ];
            })
            ->sortBy('name_km')
            ->values();

        $uncategorizedCount = $templates->filter(fn ($t) => $t->category === null)->count();

        return view('document-templates.index', compact(
            'templates',
            'studioRegistry',
            'categoriesById',
            'uncategorizedCount'
        ));
    }

    /**
     * Show the form for creating a new template.
     */
    public function create()
    {
        $this->authorizeAdmin();
        $categories        = DocumentCategory::orderBy('category_name')->get();
        $studioBuilders    = config('document_studio', []);
        $existingTemplates = DocumentTemplate::with('category')->orderBy('title')->get(['id', 'title', 'category_id', 'studio_key']);

        return view('document-templates.create', compact('categories', 'studioBuilders', 'existingTemplates'));
    }

    /**
     * Store a newly created template cleanly using Studio metadata.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $studioKeys = array_keys(config('document_studio', []));
        $validated  = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:document_categories,category_id'],
            'studio_key'  => ['nullable', 'string', 'max:100', Rule::in($studioKeys)],
        ]);

        DocumentTemplate::create([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category_id' => !empty($validated['category_id']) ? (int) $validated['category_id'] : null,
            'studio_key'  => !empty($validated['studio_key']) ? $validated['studio_key'] : null,
        ]);

        return redirect()->route('document-templates.index')
            ->with('success', __('គំរូត្រូវបានបង្កើតដោយជោគជ័យ។'));
    }

    /**
     * Show the form for editing the specified template.
     */
    public function edit(DocumentTemplate $documentTemplate)
    {
        $this->authorizeAdmin();
        $categories        = DocumentCategory::orderBy('category_name')->get();
        $studioBuilders    = config('document_studio', []);
        $existingTemplates = DocumentTemplate::with('category')
            ->where('id', '!=', $documentTemplate->id)
            ->orderBy('title')
            ->get(['id', 'title', 'category_id', 'studio_key']);

        return view('document-templates.edit', compact('documentTemplate', 'categories', 'studioBuilders', 'existingTemplates'));
    }

    /**
     * Update the specified template metadata cleanly (leaving file_path untouched).
     */
    public function update(Request $request, DocumentTemplate $documentTemplate)
    {
        $this->authorizeAdmin();

        $studioKeys = array_keys(config('document_studio', []));
        $validated  = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:document_categories,category_id'],
            'studio_key'  => ['nullable', 'string', 'max:100', Rule::in($studioKeys)],
        ]);

        $documentTemplate->update([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category_id' => !empty($validated['category_id']) ? (int) $validated['category_id'] : null,
            'studio_key'  => !empty($validated['studio_key']) ? $validated['studio_key'] : null,
        ]);

        return redirect()->route('document-templates.index')
            ->with('success', __('គំរូត្រូវបានកែប្រែដោយជោគជ័យ។'));
    }

    /**
     * Remove the specified template from storage cleanly.
     */
    public function destroy(DocumentTemplate $documentTemplate)
    {
        $this->authorizeAdmin();

        try {
            $path = $documentTemplate->file_path;
            $documentTemplate->delete();

            if ($path) {
                $disk = $this->resolveDisk($path);
                if ($disk) {
                    Storage::disk($disk)->delete($path);
                }
            }
        } catch (QueryException $e) {
            return back()->with('error', __('Cannot delete this template because it is referenced by other records.'));
        }

        return redirect()->route('document-templates.index')
            ->with('success', __('គំរូត្រូវបានលុបដោយជោគជ័យ។'));
    }

    /**
     * Download the specified template safely with sanitized filename.
     */
    public function download($id)
    {
        $template = DocumentTemplate::findOrFail($id);
        $disk     = $template->file_path ? $this->resolveDisk($template->file_path) : null;

        if (!$disk) {
            return back()->with('error', __('Template file is missing or unavailable on disk.'));
        }

        $safeTitle    = trim((string) preg_replace('/[\\\\\/\:\*\?\"\<\>\|]+/', '-', $template->title), " .-\t\n\r");
        $downloadName = ($safeTitle !== '' ? $safeTitle : 'document-template') . '.docx';

        return Storage::disk($disk)->download($template->file_path, $downloadName);
    }
}
