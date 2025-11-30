<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],

            'description' => ['nullable', 'string'],

            'isbn' => [
                'required',
                'string',
                Rule::unique('books', 'isbn')->ignore($this->route('book')->id)
            ],

            'author_id' => ['required', 'exists:authors,id'],

            'genre' => ['nullable', 'string', 'max:255'],

            'published_at' => ['nullable', 'date', 'before_or_equal:today'],

            'total_copies' => ['required', 'integer', 'min:1'],

            'available_copies' => [
                'required',
                'integer',
                'min:0',
                'lte:total_copies'  // 👈 لازم يكون أقل من أو يساوي total_copies
            ],

            'cover_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],

            'price' => ['nullable', 'numeric', 'min:0'],

            'status' => ['required', 'in:active,inactive'],
        ];
    }
}
