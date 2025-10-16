<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'price' => 'required|integer',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ];
    }
    public function messages(): array
{
    return [
        'name.required' => 'Nama produk wajib diisi.',
        'name.string' => 'Nama produk harus berupa teks.',
        'name.max' => 'Nama produk tidak boleh lebih dari 255 karakter.',
        'price.required' => 'Harga produk wajib diisi.',
        'price.integer' => 'Harga produk harus berupa angka.',
        'category.required' => 'Kategori produk wajib diisi.',
        'category.string' => 'Kategori produk harus berupa teks.',
        'category.max' => 'Kategori produk tidak boleh lebih dari 100 karakter.',
        'description.required' => 'Deskripsi produk wajib diisi.',
        'description.string' => 'Deskripsi produk harus berupa teks.',
        'image.image' => 'File harus berupa gambar.',
        'image.mimes' => 'Gambar harus berformat jpg, png, atau jpeg.',
        'image.max' => 'Ukuran gambar maksimal adalah 2MB.',
    ];
}
}
