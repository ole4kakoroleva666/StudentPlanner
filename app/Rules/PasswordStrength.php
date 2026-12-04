<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PasswordStrength implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/\A[\x20-\x7E]+\z/', (string) $value)) {
            $fail('Пароль должен содержать только латинские буквы и допустимые специальные символы.');
            return;
        }

        if (!preg_match('/\pL/u', (string) $value)) {
            $fail('Пароль должен содержать хотя бы одну букву.');
        }

        if (!preg_match('/\d/u', (string) $value)) {
            $fail('Пароль должен содержать хотя бы одну цифру.');
        }
    }
}
