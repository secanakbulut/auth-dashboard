<?php

namespace App\Support;

class NumberInsights
{
    public static function for(int $n): array
    {
        $abs = abs($n);

        $facts = [
            'value' => $n,
            'type' => self::describeType($n),
            'binary' => '0b' . decbin($abs),
            'hex' => '0x' . strtoupper(dechex($abs)),
            'is_prime' => $abs > 1 && self::isPrime($abs),
            'prime_factors' => $abs > 1 ? self::primeFactors($abs) : [],
            'square_root' => round(sqrt($abs), 4),
            'squared' => $n * $n,
            'roman' => $abs > 0 && $abs <= 3999 ? self::roman($abs) : null,
        ];

        return $facts;
    }

    public static function describeType(int $n): string
    {
        if ($n === 0) return 'zero';
        if ($n < 0) return 'negative';
        return 'positive';
    }

    public static function isPrime(int $n): bool
    {
        if ($n < 2) return false;
        if ($n % 2 === 0) return $n === 2;
        for ($i = 3; $i * $i <= $n; $i += 2) {
            if ($n % $i === 0) return false;
        }
        return true;
    }

    public static function primeFactors(int $n): array
    {
        $factors = [];
        for ($i = 2; $i * $i <= $n; $i++) {
            while ($n % $i === 0) {
                $factors[] = $i;
                $n = intdiv($n, $i);
            }
        }
        if ($n > 1) $factors[] = $n;
        return $factors;
    }

    public static function roman(int $n): string
    {
        $map = [
            1000 => 'M', 900 => 'CM', 500 => 'D', 400 => 'CD',
            100 => 'C', 90 => 'XC', 50 => 'L', 40 => 'XL',
            10 => 'X', 9 => 'IX', 5 => 'V', 4 => 'IV', 1 => 'I',
        ];
        $r = '';
        foreach ($map as $v => $s) {
            while ($n >= $v) { $r .= $s; $n -= $v; }
        }
        return $r;
    }
}
