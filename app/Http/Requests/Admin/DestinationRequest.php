<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DestinationRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Admin middleware already handles authorization
    }

    public function rules()
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:255',
            'featured' => 'sometimes|boolean',
            'order' => 'nullable|integer',
            'active' => 'sometimes|boolean'
        ];

        // Image validation based on request type
        if ($isUpdate) {
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
        } else {
            $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Destination name is required',
            'description.required' => 'Description is required',
            'image.required' => 'Please select an image',
            'image.image' => 'File must be an image',
            'image.mimes' => 'Supported formats: jpeg, png, jpg, gif, webp',
            'image.max' => 'Image size must not exceed 5MB',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'featured' => $this->boolean('featured'),
            'active' => $this->boolean('active'),
        ]);
    }
}