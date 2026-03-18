<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->usertype === 'admin';
        // You could also check ownership: $this->post->user_id === auth()->id()
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
        'title.required'       => 'Title is required',
        'description.required' => 'Description is required',

        'title.max'            => 'Title may not be longer than 255 characters',
        'description.min'      => 'Description must be at least 10 characters long',
        'image.image'          => 'The selected file must be an image',
        'image.mimes'          => 'Only JPG, PNG, GIF, WEBP are allowed',
        'image.max'            => 'Image size must not exceed 5MB',
        ];
    }
}