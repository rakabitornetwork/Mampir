<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SavePricingTierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('manage-site');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'price_label' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'features' => ['array'],
            'features.*' => ['string', 'max:255'],
            'button_text' => ['required', 'string', 'max:100'],
            'is_highlighted' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * Drop empty feature rows left over from the dynamic list.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'features' => array_values(array_filter(
                (array) $this->input('features', []),
                fn (mixed $feature): bool => filled($feature),
            )),
        ]);
    }
}
