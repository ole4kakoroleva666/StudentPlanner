<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Вход – SP</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('media/favicon.svg') }}">

    @vite(['resources/css/login.css'])
</head>

<body>
    <main>
        <div class="container-login">
            <div class="login">
                <h1>Войти</h1>

                <form method="POST" action="/login">
                    @csrf

                    <div class="login-input">
                        <input type="text" name="login" placeholder="Адрес электронной почты/Имя пользователя" value="{{ old('login') }}" required>

                        @error('login')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="login-input last-input">
                        <input type="password" name="password" placeholder="Пароль" required>

                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="login-actions">
                        <button type="submit" class="login-btn">Войти</button>
                        <div class="register-link">
                            У вас еще нет аккаунта? <a href="/register">Зарегистрироваться</a>
                        </div>
                    </div>
                </form>

                @if(session('status'))
                    <div class="alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-error">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>

    </main>
</body>

</html>