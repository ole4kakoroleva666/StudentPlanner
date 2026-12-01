<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Вход – SP</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('media/favicon.svg') }}">

    @vite(['resources/css/login.css', 'resources/js/login.js'])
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

                    <div class="login-forgot">
                        <a href="/forgot-password" id="openForgotModal">Забыли пароль?</a>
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

        <div class="forgot-backdrop" id="forgotModalBackdrop" hidden>
            <div class="forgot-modal" role="dialog" aria-modal="true" aria-labelledby="forgotModalTitle">
                <div class="forgot-modal-head">
                    <h2 id="forgotModalTitle">Восстановление пароля</h2>
                    <button type="button" class="forgot-modal-close" id="forgotModalClose" aria-label="Закрыть">×</button>
                </div>
                <form id="forgotPasswordForm" class="forgot-modal-body">
                    <p class="forgot-desc">Укажите email, привязанный к вашему аккаунту, и мы подготовим ссылку для смены пароля.</p>
                    <input type="email" id="forgotEmailInput" class="forgot-input" placeholder="Ваш email" required>
                    <p class="forgot-error" id="forgotError"></p>
                    <div class="forgot-success" id="forgotSuccess" hidden></div>
                    <div class="forgot-actions">
                        <button type="button" class="forgot-btn-cancel" id="forgotCancelBtn">Отмена</button>
                        <button type="submit" class="forgot-btn-submit" id="forgotSubmitBtn">Сбросить пароль</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>

</html>