<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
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
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'publisher'      => 'required|string|max:255',
            'year'           => 'required|digits:4|integer',
            'stock'          => 'required|integer|min:0',

            'isbn'           => 'required|string|max:255|unique:books,isbn',
            'category'       => 'required|string|max:100',
            'description'    => 'nullable|string',
            'cover_image'    => 'nullable|string|max:255',
            'language'       => 'required|string|max:50',
            'shelf_location' => 'required|string|max:50',
            'status'         => 'required|in:available,borrowed',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Title wajib diisi.',
            'author.required' => 'Author wajib diisi.',
            'publisher.required' => 'Publisher wajib diisi.',
            'year.required' => 'Year wajib diisi.',
            'year.digits' => 'Year harus 4 digit.',
            'stock.required' => 'Stock wajib diisi.',
            'stock.min' => 'Stock tidak boleh kurang dari 0.',

            'isbn.required' => 'ISBN wajib diisi.',
            'isbn.unique' => 'ISBN sudah terdaftar.',

            'category.required' => 'Category wajib diisi.',
            'language.required' => 'Language wajib diisi.',
            'shelf_location.required' => 'Shelf location wajib diisi.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
