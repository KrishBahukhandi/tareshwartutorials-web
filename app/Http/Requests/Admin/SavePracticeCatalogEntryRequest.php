<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class SavePracticeCatalogEntryRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($label = $this->input('label'))) {
            $this->merge(['label' => Str::squish($label)]);
        }
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        $rules = ['label' => ['required', 'string', 'max:180', 'regex:/[\p{L}\p{N}]/u']];

        if ($this->route('catalogLevel') === 'chapters') {
            $rules['number'] = ['required', 'integer', 'between:1,999'];
        }

        return $rules;
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['label' => $this->route('catalogLevel') === 'chapters' ? 'chapter title' : 'name', 'number' => 'chapter number'];
    }
}
