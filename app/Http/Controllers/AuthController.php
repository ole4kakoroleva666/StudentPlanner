<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\PasswordStrength;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    
    public function showRegister()
    {
        return view('register');
    }

    
    public function register(Request $request)
    {
        
        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:users,email',
            'username' => ['required', 'string', 'min:3', 'max:20', 'regex:/\A[A-Za-z0-9_.-]+\z/', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed', new PasswordStrength()],
        ], [
            'email.required' => 'Введите email',
            'email.email' => 'Введите корректный email',
            'email.unique' => 'Этот email уже зарегистрирован',
            'username.required' => 'Введите имя пользователя',
            'username.min' => 'Имя должно содержать минимум 3 символа',
            'username.max' => 'Имя не должно превышать 20 символов',
            'username.regex' => 'Имя пользователя может содержать только латинские буквы, цифры и символы . _ -',
            'username.unique' => 'Это имя уже занято',
            'password.required' => 'Введите пароль',
            'password.min' => 'Пароль должен содержать минимум 6 символов',
            'password.confirmed' => 'Пароли не совпадают',
        ]);

        
        $user = User::create([
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => $validated['password'],
        ]);

        
        Auth::login($user);

        
        return redirect('/')->with('success', 'Регистрация прошла успешно!');
    }

    
    public function showLogin()
    {
        return view('login');
    }

    
    public function login(Request $request)
    {
        
        $credentials = $request->validate([
            'login' => ['required', 'string', 'regex:/\A[A-Za-z0-9@._+-]+\z/'],
            'password' => ['required', 'string', 'regex:/\A[\x20-\x7E]+\z/'],
        ], [
            'login.required' => 'Введите email или имя пользователя',
            'login.regex' => 'Логин должен содержать латинские буквы и допустимые символы email.',
            'password.required' => 'Введите пароль',
            'password.regex' => 'Пароль должен содержать только латинские буквы, цифры и специальные символы.',
        ]);

        
        $fieldType = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        
        if (Auth::attempt([$fieldType => $credentials['login'], 'password' => $credentials['password']])) {
            $request->session()->regenerate(); 
            return redirect()->intended('/');   
        }

        
        return back()->withErrors([
            'login' => 'Неверное имя пользователя/email или пароль.',
        ])->onlyInput('login');
    }

    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

}
