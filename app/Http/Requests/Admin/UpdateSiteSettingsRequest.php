<?php

namespace App\Http\Requests\Admin;

use App\Enums\SiteMode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiteSettingsRequest extends FormRequest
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
            'site_name' => ['required', 'string', 'max:100'],
            'active_mode' => ['required', Rule::enum(SiteMode::class)],
            'enable_sound_effects' => ['required', 'boolean'],
            'registration_enabled' => ['required', 'boolean'],

            'gate_enabled' => ['required', 'boolean'],
            'gate_title' => ['required', 'string', 'max:255'],
            'gate_message' => ['required', 'string', 'max:1000'],
            'gate_queue_number' => ['required', 'string', 'max:50'],
            'gate_wait_estimate' => ['required', 'string', 'max:1000'],
            'gate_bypass_text' => ['required', 'string', 'max:255'],

            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:1000'],
            'cta_text' => ['required', 'string', 'max:100'],
            'cta_dodge_count' => ['required', 'integer', 'min:0', 'max:50'],
            'cta_surrender_text' => ['required', 'string', 'max:255'],
            'server_statuses' => ['required', 'array', 'min:1'],
            'server_statuses.*' => ['required', 'string', 'max:255'],

            'exit_trap_enabled' => ['required', 'boolean'],
            'exit_trap_every_time' => ['required', 'boolean'],
            'exit_trap_headline' => ['required', 'string', 'max:255'],
            'exit_trap_message' => ['required', 'string', 'max:1000'],
            'exit_trap_button' => ['required', 'string', 'max:100'],

            'normal_hero_title' => ['required', 'string', 'max:255'],
            'normal_hero_subtitle' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * Drop empty status rows left over from the dynamic list.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'server_statuses' => array_values(array_filter(
                (array) $this->input('server_statuses', []),
                fn (mixed $status): bool => filled($status),
            )),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'server_statuses.required' => 'Minimal satu status server palsu harus diisi. Bohong itu butuh bahan.',
        ];
    }
}
