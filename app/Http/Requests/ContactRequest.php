<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|min:2|max:50',
            'email' => ['required', 'email'],
            'subject' => 'required',
            'message' => 'required'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Не ввели Имя',
            'name.min' => 'Имя не менее 2 букв',
            'name.max' => 'Имя не более 50 букв',
            'email.required' => 'Не ввели Email',
            'subject.required' => 'Не ввели Тему',
            'message.required' => 'Не ввели Сообщение',
            'email.email' => 'Не ввели Email',
        ];
    }
}
