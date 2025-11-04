<?php

namespace App\Http\Requests\posts;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'nullable|string',
            'category_id' => 'required|exists:categories,id', // Проверка, что категория существует
            'tags' => '',
        ];
    }
//    кастомные ошибки по желанию
//    public function messages(): array
//    {
//        return [
//            'title.required' => 'Поле "Заголовок" обязательно для заполнения',
//            'title.max' => 'Заголовок не может быть длиннее 255 символов',
//            'content.required' => 'Поле "Содержание" обязательно для заполнения',
//            'category_id.required' => 'Необходимо выбрать категорию',
//            'category_id.exists' => 'Выбранная категория не существует',
//        ];
//    }
}
