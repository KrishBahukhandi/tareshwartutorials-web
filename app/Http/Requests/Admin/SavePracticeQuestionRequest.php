<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SavePracticeQuestionRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        $text = ['string', 'not_regex:/\x00/', 'max:65535'];

        return [
            'chapter_id' => ['nullable', 'integer', 'min:1'],
            'prompt' => ['required', ...$text],
            'options' => ['required', 'array:A,B,C,D', 'size:4'],
            'options.*' => ['required', 'distinct:strict', ...$text],
            'correct_option' => ['required', 'string', 'in:A,B,C,D'],
            'reasoning' => ['required', ...$text],
            'solution' => ['nullable', ...$text],
            'passage' => ['nullable', ...$text],
            'topic' => ['nullable', 'string', 'not_regex:/\x00/', 'max:255'],
            'after' => ['sometimes', 'in:another'],
            'revision' => [$this->isMethod('patch') ? 'required' : 'nullable', 'string', 'size:64'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'options.*.distinct' => 'Give four different answer options.',
            'options.*.required' => 'Fill in all four answer options.',
            'correct_option.required' => 'Mark one option as correct.',
            'prompt.required' => 'Enter a question.',
        ];
    }

    public function formUrl(): string
    {
        $question = $this->route('question');

        return route('practice-admin.assignments.questions.'.($question === null ? 'create' : 'edit'),
            $question === null ? [$this->route('assignment')] : [$this->route('assignment'), $question]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->formUrl();
    }
}
