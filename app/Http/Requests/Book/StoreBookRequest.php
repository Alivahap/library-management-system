<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
       // Sadece 'manage-library' yetkisi (admin) olanlar kitap ekleyebilir
        return $this->user()->can('manage-library');
    }

    public function rules(): array
    {
        return [
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],
            'title' => 'required|string|min:3|max:255',
            'summary' => 'required|string|max:500',
            'description' => 'required|string',
            'image' => [
                'nullable',
                'file',            
                'image',           
                'mimes:jpeg,png,jpg,webp', 
                'max:2048',         
                'dimensions:min_width=100,min_height=100', // Boş/sahte dosyaları engellemek için minimum piksel kontrolü
            ],
        ];
    }
}