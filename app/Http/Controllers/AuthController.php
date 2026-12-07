<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => 'required|string|min:3|max:50|unique:users,login',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'login.required' => 'Введите логин.',
            'login.unique' => 'Такой логин уже занят.',
            'login.min' => 'Логин должен быть не короче 3 символов.',
            'password.required' => 'Введите пароль.',
            'password.min' => 'Пароль должен быть не короче 6 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
        ]);

        // Новый пользователь получает роль «user». Пароль хешируется в модели (cast 'hashed').
        $user = User::create([
            'login' => $data['login'],
            'password' => $data['password'],
            // Если роли «user» ещё нет в справочнике (сидер не запускали) — создаём её
            'role_id' => Role::firstOrCreate(['name' => 'user'])->id,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('ok', 'Регистрация прошла успешно.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Введите логин.',
            'password.required' => 'Введите пароль.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['login' => 'Неверный логин или пароль.'])
            ->onlyInput('login');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
