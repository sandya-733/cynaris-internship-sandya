<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'title' => [
                'required',
                'min:5',
                'max:255',
                Rule::unique('posts', 'title')->ignore($post),
            ],
            'body' => 'required|min:10|max:5000',
        ];
    }
}
