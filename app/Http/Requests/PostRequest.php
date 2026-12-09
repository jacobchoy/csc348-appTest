<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        // the policy handles who can edit, so just let it through here
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'max:1000'],
            'category' => ['required', 'in:general,announcement,seat_swap'],
            'image' => ['nullable', 'image', 'max:2048'],
            'show_seat' => ['nullable', 'boolean'],
        ];
    }
}
