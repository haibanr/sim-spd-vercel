<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $email = $this->input('email');

        if (is_string($email)) {
            $this->merge(['email' => strtolower(trim($email))]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $divisions = ['DIKPER', 'AOPP', 'PROK', 'AKLH', 'DKE', 'KOMANDO'];

        return [
            'name' => ['required', 'string', 'max:120'],
            'student_id' => [
                'required',
                'string',
                'max:50',
                Rule::unique('registrations', 'student_id'),
                Rule::unique('registrations', 'nim_or_id'),
            ],
            'email' => ['required', 'string', 'email:rfc', 'max:254', 'ends_with:@stis.ac.id', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'division_first' => ['required', 'string', Rule::in($divisions), Rule::exists('divisions', 'name')],
            'division_second' => ['required', 'string', 'different:division_first', Rule::in($divisions), Rule::exists('divisions', 'name')],
            'motivation' => ['required', 'string', 'min:20', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.ends_with' => 'Email harus menggunakan domain @stis.ac.id.',
        ];
    }
}
