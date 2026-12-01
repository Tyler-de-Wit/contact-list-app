<?php

declare(strict_types=1);

namespace App\Http\Requests\Client;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class StoreMessageRequest extends FormRequest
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
            'contact_id' => ['sometimes', 'required', 'exists:contacts,id'],
            'topic_id' => ['required', 'exists:topics,id'],
            'name' => ['required', 'string', 'max:16', 'unique:messages'],
            'email' => [
                'required',
                'string',
                'max:255',
                'email:rfc',
                'exists:users',
            ],
            'subject' => ['required', 'string', 'max:16'],
            'message' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Please give a value for :attribute',
            'string' => ':attribute must contain text',
            'max' => 'Maximum length of :attribute is :max',
            'unique' => 'The :attribute has already been taken.',
            'email' => 'The email address must be in a valid format.',
            'exists' => 'The emaill address must belong to a registered user.',
        ];
    }
}
