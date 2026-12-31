<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GradePracticePreviewRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'preview_id' => ['required', 'string', 'size:64'],
            'answers' => ['required', 'array', 'list'],
            'answers.*' => ['required', 'integer', 'between:0,3'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('practice-admin.assignments.preview', $this->route('assignment'));
    }
}
