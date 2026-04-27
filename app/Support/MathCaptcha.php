<?php

namespace App\Support;

class MathCaptcha
{
    public static function generate(): array
    {
        $a = random_int(2, 12);
        $b = random_int(2, 12);
        $op = ['+', '-', '*'][random_int(0, 2)];

        $answer = match ($op) {
            '+' => $a + $b,
            '-' => $a - $b,
            '*' => $a * $b,
        };

        $token = bin2hex(random_bytes(8));

        session(["captcha.$token" => $answer]);

        return [
            'token' => $token,
            'question' => "$a $op $b",
        ];
    }

    public static function check(string $token, string $answer): bool
    {
        $key = "captcha.$token";
        $expected = session($key);
        session()->forget($key);

        if ($expected === null) return false;

        return (int) $answer === (int) $expected;
    }
}
