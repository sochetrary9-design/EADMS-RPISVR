<?php

namespace App\Http\Controllers;

use App\Models\DocumentTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentTemplateController extends Controller
{
    /**
     * Display a listing of the templates.
     */
    public function index()
    {
        $templates = DocumentTemplate::latest()->paginate(10);
        return view('document-templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new template.
     */
    public function create()
    {
        return view('document-templates.create');
    }

    /**
     * Store a newly created template in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'template_file' => 'required|file|mimes:docx|max:5120'
        ]);

        $filePath = $request->file('template_file')->store('templates', 'public');

        DocumentTemplate::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'file_path' => $filePath
        ]);

        return redirect()->route('document-templates.index')
            ->with('success', __('គំរូត្រូវបានបង្កើតដោយជោគជ័យ។'));
    }

    /**
     * Show the form for editing the specified template.
     */
    public function edit(DocumentTemplate $documentTemplate)
    {
        return view('document-templates.edit', compact('documentTemplate'));
    }

    /**
     * Update the specified template in storage.
     */
    public function update(Request $request, DocumentTemplate $documentTemplate)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'template_file' => 'nullable|file|mimes:docx|max:5120'
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description']
        ];

        if ($request->hasFile('template_file')) {
            // Delete old file
            if ($documentTemplate->file_path && Storage::disk('public')->exists($documentTemplate->file_path)) {
                Storage::disk('public')->delete($documentTemplate->file_path);
            }
            $data['file_path'] = $request->file('template_file')->store('templates', 'public');
        }

        $documentTemplate->update($data);

        return redirect()->route('document-templates.index')
            ->with('success', __('គំរូត្រូវបានកែប្រែដោយជោគជ័យ។'));
    }

    /**
     * Remove the specified template from storage.
     */
    public function destroy(DocumentTemplate $documentTemplate)
    {
        if ($documentTemplate->file_path && Storage::disk('public')->exists($documentTemplate->file_path)) {
            Storage::disk('public')->delete($documentTemplate->file_path);
        }
        
        $documentTemplate->delete();

        return redirect()->route('document-templates.index')
            ->with('success', __('គំរូត្រូវបានលុបដោយជោគជ័យ។'));
    }

    /**
     * Download the specified template.
     */
    public function download($id)
    {
        $template = DocumentTemplate::findOrFail($id);
        $filePath = storage_path('app/public/' . $template->file_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'File not found.');
        }
        
        return response()->download($filePath, $template->title . '.docx');
    }
}

