<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleSearchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the input data for validation by trimming string filters.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'category' => $this->normalizeString($this->input('category')),
            'brand' => $this->normalizeString($this->input('brand')),
            'model' => $this->normalizeString($this->input('model')),
            'min_price' => $this->normalizeNumeric($this->input('min_price')),
            'max_price' => $this->normalizeNumeric($this->input('max_price')),
            'location' => $this->normalizeString($this->input('location')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'category' => [
                'nullable',
                'string',
                Rule::in([
                    'cars',
                    'suvs',
                    'vans',
                    'motorcycles',
                    'trucks',
                    'buses',
                    'other-vehicles',
                ]),
            ],
            'brand' => ['nullable', 'string', 'max:80'],
            'model' => ['nullable', 'string', 'max:80'],
            'min_price' => ['nullable', 'integer', 'min:0', 'max:100000000'],
            'max_price' => [
                'nullable',
                'integer',
                'min:0',
                'max:100000000',
                Rule::when($this->filled('min_price'), ['gte:min_price']),
            ],
            'location' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * Get custom validation messages for vehicle search filters.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.in' => 'Please select a valid vehicle category.',
            'min_price.integer' => 'Minimum price must be a whole number.',
            'min_price.min' => 'Minimum price cannot be negative.',
            'max_price.integer' => 'Maximum price must be a whole number.',
            'max_price.min' => 'Maximum price cannot be negative.',
            'max_price.gte' => 'Maximum price must be greater than or equal to minimum price.',
        ];
    }

    /**
     * Return validated non-empty query parameters for clean redirect URLs.
     *
     * @return array<string, string|int>
     */
    public function sanitizedFilters(): array
    {
        $validated = $this->validated();

        return array_filter(
            $validated,
            static fn (mixed $value): bool => $value !== null && $value !== ''
        );
    }

    private function normalizeString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function normalizeNumeric(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value)) {
            $cleaned = trim(str_replace([',', '$', ' '], '', $value));

            return $cleaned === '' ? null : $cleaned;
        }

        return $value;
    }
}
