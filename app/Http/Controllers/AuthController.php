<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
            'username' => 'required|string|min:3|max:20|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.required' => 'Введите email',
            'email.email' => 'Введите корректный email',
            'email.unique' => 'Этот email уже зарегистрирован',
            'username.required' => 'Введите имя пользователя',
            'username.min' => 'Имя должно содержать минимум 3 символа',
            'username.max' => 'Имя не должно превышать 20 символов',
            'username.unique' => 'Это имя уже занято',
            'password.required' => 'Введите пароль',
            'password.min' => 'Пароль должен содержать минимум 6 символов',
            'password.confirmed' => 'Пароли не совпадают',
        ]);

        
        $user = User::create([
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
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
            'login' => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required' => 'Введите email или имя пользователя',
            'password.required' => 'Введите пароль',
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
