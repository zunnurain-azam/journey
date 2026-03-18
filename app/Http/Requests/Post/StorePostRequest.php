<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->usertype === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'image'       => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
        ];
    }

    /**
     * Custom messages (optional but very helpful)
     */
    public function messages(): array
    {
        return [
        'title.required'       => 'Title is required',
        'description.required' => 'Description is required',
        'image.required'       => 'Image is required',

        'title.max'            => 'Title may not be longer than 255 characters',
        'description.min'      => 'Description must be at least 10 characters long',
        'image.image'          => 'The selected file must be an image',
        'image.mimes'          => 'Only JPG, PNG, GIF, WEBP are allowed',
        'image.max'            => 'Image size must not exceed 5MB',
    ];
    }
}