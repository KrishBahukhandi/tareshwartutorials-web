<?php

namespace App\Http\Requests\Admin;

use App\Support\PracticeAssignmentCsv;
use App\Support\PracticeCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StorePracticeAssignmentRequest extends FormRequest
{
    protected $redirectRoute = 'practice-admin.assignments.index';

    protected function prepareForValidation(): void
    {
        if (is_string($title = $this->input('title'))) {
            $this->merge(['title' => Str::squish($title)]);
        }
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180', 'regex:/[\p{L}\p{N}]/u', 'not_regex:/\x00/'],
            'class_id' => ['required', 'integer', 'min:1'],
            'subject_id' => ['required', 'integer', 'min:1'],
            'scope' => ['required', 'in:chapter,full'],
            'chapter_id' => ['required_if:scope,chapter', 'prohibited_if:scope,full', 'nullable', 'integer', 'min:1'],
            'difficulty' => ['required', Rule::in(array_keys(PracticeCatalog::DIFFICULTIES))],
            'source' => ['sometimes', 'required', 'in:csv,manual'],
            'csv' => ['bail', 'exclude_if:source,manual', 'required', 'file', 'max:'.PracticeAssignmentCsv::MAX_KB, 'extensions:csv', 'mimetypes:text/plain,text/csv,application/csv,text/x-csv'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['class_id' => 'class', 'subject_id' => 'subject', 'chapter_id' => 'chapter', 'csv' => 'questions CSV'];
    }
}
