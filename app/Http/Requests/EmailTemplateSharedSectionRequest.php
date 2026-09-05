<?php

namespace App\Http\Requests;

use App\Models\EmailTemplateSharedSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmailTemplateSharedSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('placeholder_key'))) {
            $this->merge(['placeholder_key' => strtolower(trim($this->input('placeholder_key')))]);
        }
    }

    public function rules(): array
    {
        $section = $this->route('sharedSection');
        $sectionId = $section instanceof EmailTemplateSharedSection ? $section->id : null;

        return [
            'name' => ['required', 'string', 'max:150'],
            'placeholder_key' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z][a-z0-9_]*$/',
                Rule::unique('email_template_shared_sections', 'placeholder_key')->ignore($sectionId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'content_html' => ['required', 'string', 'max:2000000'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
