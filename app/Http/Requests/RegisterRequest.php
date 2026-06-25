<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    // Разрешаем выполнение этого запроса всем пользователям
    public function authorize(): bool
    {
        return true;
    }

    // Переносим сюда все правила валидации под вашу модель User
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'device_name' => ['required', 'string'],
        ];
    }
}
