<?php

declare(strict_types=1);

namespace App\Http\Requests\Client;

use App\Models\Message;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateMessageRequest extends FormRequest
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
            'topic_id' => ['sometimes', 'required', 'exists:topics,id'],
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:16',
                Rule::unique(Message::class)->ignoreModel(
                    $this->route('message'),
                ),
            ],
            'email' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                'email:rfc',
                'exists:users',
            ],
            'subject' => ['sometimes', 'required', 'string', 'max:16'],
            'message' => ['sometimes', 'required', 'string'],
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
