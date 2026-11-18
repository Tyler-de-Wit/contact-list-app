<?php

declare(strict_types=1);

namespace App\Http\Requests\Client;

use App\Models\Company;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateCompanyRequest extends FormRequest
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
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique(Company::class)->ignoreModel(
                    $this->route('company'),
                ),
            ],
            'city' => [
                'sometimes',
                'required',
                'string',
                'max:9',
                Rule::in([
                    'Perth',
                    'Adelaide',
                    'Brisbane',
                    'Melbourne',
                    'Sydney',
                    'Hobart',
                ]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Please give a value for :attribute',
            'string' => ':attribute must contain text',
            'max' => 'Maximum length of :attribute is :max',
            'unique' => 'The :attribute has already been taken.',
            'in' => 'The city must be either Perth, Adelaide, Brisbane, Melbourne, Sydney or Hobart',
        ];
    }

    // Capitalize the first letter of the city field
    protected function prepareForValidation(): void
    {
        if (null === ! $this->city) {
            $this->merge([
                'city' => ucfirst(mb_strtolower($this->city)),
            ]);
        }
    }
}
