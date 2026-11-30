<?php

declare(strict_types=1);

namespace App\Http\Requests\Client;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class StoreContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return null !== $this->user();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'companies_id' => ['required', 'ulid', 'exists:companies,id'],
            'first_name' => ['required', 'string', 'max:64'],
            'last_name' => ['required', 'string', 'max:64'],
            'email' => [
                'required',
                'string',
                'max:255',
                'email:rfc',
                'unique:contacts',
            ],
            'phone_number' => [
                'nullable',
                'string',
                'max:12',
                'unique:contacts',
            ],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Messages for if the validation rules fail
     */
    public function messages(): array
    {
        return [
            'required' => 'Please give a value for :attribute',
            'nullable' => 'You may leave :attribute empty',
            'string' => ':attribute must contain text',
            'max' => 'Maximum length of :attribute is :max',
            'unique' => 'The :attribute has already been taken.',
            'email' => 'The email address must be in a valid format.',
        ];
    }
}
