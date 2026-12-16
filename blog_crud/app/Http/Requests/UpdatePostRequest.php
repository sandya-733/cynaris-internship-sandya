<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'min:3',
                'max:255',
                Rule::unique('posts', 'title')->ignore($this->route('post')),
            ],
            'content' => 'required|min:10|max:5000',
        ];
    }
}