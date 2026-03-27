<?php

namespace Whitecube\Price;

class BrickMoneyInput
{
    /**
     * Methods that no longer accept floats directly.
     */
    private const FLOAT_SENSITIVE_METHODS = [
        'of' => [0],
        'ofMinor' => [0],
        'plus' => [0],
        'minus' => [0],
        'multipliedBy' => [0],
        'dividedBy' => [0],
        'quotient' => [0],
        'quotientAndRemainder' => [0],
        'convertedTo' => [0],
        'compareTo' => [0],
        'isEqualTo' => [0],
        'isLessThan' => [0],
        'isLessThanOrEqualTo' => [0],
        'isGreaterThan' => [0],
        'isGreaterThanOrEqualTo' => [0],
        'setExchangeRate' => [0],
    ];

    public static function normalizeMethodArguments(string $method, array $arguments): array
    {
        foreach (self::FLOAT_SENSITIVE_METHODS[$method] ?? [] as $index) {
            if (array_key_exists($index, $arguments) && is_float($arguments[$index])) {
                $arguments[$index] = (string) $arguments[$index];
            }
        }

        return $arguments;
    }

    public static function normalizeScalar(mixed $value): mixed
    {
        return is_float($value) ? (string) $value : $value;
    }
}
