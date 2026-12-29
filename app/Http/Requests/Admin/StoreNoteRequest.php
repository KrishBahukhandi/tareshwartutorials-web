<?php

namespace App\Http\Requests\Admin;

use App\Models\FreeResource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNoteRequest extends FormRequest
{
    public const PDF_RULES = ['required', 'file', 'mimes:pdf', 'extensions:pdf', 'max:20480'];

    /** @return array<string, array<mixed>> */
    public function rules(): array
    {
        $level = $this->input('class_level');
        $subjects = is_string($level) || is_int($level) ? FreeResource::subjectsForClass((string) $level) : [];

        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:20000'],
            'type' => ['sometimes', 'in:note'],
            'class_level' => ['required', 'in:10,11,12'],
            'subject' => ['required', 'string', Rule::in($subjects)],
            'chapter' => ['nullable', 'string', 'max:200'],
            'board' => ['nullable', 'string', 'max:50'],
            'file' => self::PDF_RULES,
            'is_published' => ['boolean'],
        ];
    }
}
