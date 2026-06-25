<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

class RegisterController extends Controller
{
    // Обработка запроса на регистрацию нового пользователя.

    public function register(RegisterRequest $request)
    {
        // $request->validated() вернет только те данные, которые прошли проверку
        $user = User::create($request->validated());

        // Выпуск токена Sanctum
        $token = $user->createToken($request->device_name)->plainTextToken;

        // JSON-ответ
        return response()->json([
            'message' => 'Регистрация прошла успешно!',
            'token' => $token,
            'user' => $user
        ], 201);
    }
}
