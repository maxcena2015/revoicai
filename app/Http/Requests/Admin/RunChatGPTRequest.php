<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Admin playground: send a raw chat completion request and preview how it is parsed.
 * The request body itself is validated by ChatGPT::validator().
 */
class RunChatGPTRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'request' => ['required', 'array'],
            'output_format_id' => ['nullable', 'integer', 'exists:output_formats,id'],
            'blacklist_items' => ['nullable', 'array'],
            'blacklist_items.*' => ['string'],
        ];
    }
}
