<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbncode' => [
                'required',
                'string',
                'size:13',
                Rule::unique('books', 'isbncode')->ignore($this->route('book')),
            ],
            'publicationdate' => 'required|date',
            'explanatory' => 'nullable|string|max:255',
            'image_url' => 'nullable|url',
            'genre_ids' => 'required|array|min:1',
            'genre_ids.*' => 'required|integer|exists:genres,id',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'タイトルは必須です。',
            'title.max' => 'タイトルは255字以内で入力してください。',
            'author.required' => '著者名は必須です。',
            'author.max' => '著者名は255字以内で入力してください。',
            'isbncode.required' => 'ISBNコードは必須です。',
            'isbncode.size' => '13字のISBNコードを入力してください。',
            'isbncode.unique' => 'このISBNコードは既に登録されています。',
            'publicationdate.required' => '出版日は必須です。',
            'publicationdate.date' => '正しい日付を入力してください。',
            'explanatory.max' => '説明文は255字以内で入力してください。',
            'image_url.url' => 'URL形式で入力してください。',
            'genre_ids.required' => 'ジャンルを1つ以上選択してください。',
            'genre_ids.min' => 'ジャンルを1つ以上選択してください。',
            'genre_ids.*.exists' => '存在しないジャンルが選択されています。',
        ];
    }
}
