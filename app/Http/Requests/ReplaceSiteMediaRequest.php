<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReplaceSiteMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'image' => [
                'required',
                'file',
                'image',
                'mimes:webp',
                'mimetypes:image/webp',
                'max:5120',
            ],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.mimes' => 'Only WebP (.webp) images are allowed.',
            'image.mimetypes' => 'The uploaded file must be a valid WebP image.',
            'image.max' => 'The WebP image must not exceed 5 MB.',
        ];
    }
}
