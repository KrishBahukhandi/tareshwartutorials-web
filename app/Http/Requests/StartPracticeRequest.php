<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StartPracticeRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'delivery' => ['required', 'in:screen,email'],
            'name' => ['exclude_unless:delivery,email', 'required', 'string', 'max:60', 'regex:/\A[\p{L}\p{M}][\p{L}\p{M} .’\'-]*\z/u'],
            'email' => ['exclude_unless:delivery,email', 'required', 'email:rfc', 'max:254'],
            'adult_recipient' => ['exclude_unless:delivery,email', 'required', 'accepted'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.regex' => 'Enter a name using letters, spaces, apostrophes or hyphens.',
            'adult_recipient.accepted' => 'Confirm that you are 18 or older and this is your email address.',
        ];
    }
}
