<?php

namespace App\Http\Requests;

use App\Models\Document;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $docParam = $this->route('document');
        $document = $docParam instanceof Document
            ? $docParam
            : Document::findOrFail($docParam);

        return Auth::check() && Auth::user()->can('update', $document);
    }

    public function rules(): array
    {
        $docParam = $this->route('document');
        $docId = $docParam instanceof Document ? $docParam->document_id : $docParam;

        $receiveDateRules = ['nullable', 'date'];
        if ($this->filled('issue_date')) {
            $receiveDateRules[] = 'after_or_equal:issue_date';
        }

        return [
            'document_no'    => [
                'required',
                'string',
                'max:80',
                Rule::unique('documents', 'document_no')->ignore($docId, 'document_id'),
            ],
            'title'          => 'required|string|max:500',
            'category_id'    => 'required|exists:document_categories,category_id',
            'department_id'  => 'required|exists:departments,department_id',
            'issue_date'     => 'nullable|date',
            'receive_date'   => $receiveDateRules,
            'security_level' => 'required|in:public,normal,confidential,secret',
            'description'    => 'nullable|string|max:2000',
            'files'          => 'nullable|array',
            'files.*'        => 'file|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg|max:20480',
        ];
    }

    public function messages(): array
    {
        return [
            'receive_date.after_or_equal' => __('Receive date must be on or after the issue date.'),
            'files.*.mimes'               => __('Only PDF, DOC, DOCX, XLS, XLSX, PNG, JPG files are allowed.'),
            'files.*.max'                 => __('Each uploaded file must not exceed 20MB.'),
        ];
    }
}

