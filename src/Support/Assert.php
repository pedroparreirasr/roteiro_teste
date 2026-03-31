<?php

declare(strict_types=1);

namespace AdiantiTestKit\Support;

use AdiantiTestKit\Exceptions\TestFailureException;

final class Assert
{
    public static function true(bool $condition, string $message): void
    {
        if (!$condition) {
            throw new TestFailureException($message);
        }
    }

    public static function notNull(mixed $value, string $message): void
    {
        self::true($value !== null, $message);
    }

    public static function null(mixed $value, string $message): void
    {
        self::true($value === null, $message);
    }

    public static function same(mixed $expected, mixed $actual, string $message): void
    {
        self::true($expected === $actual, $message);
    }

    public static function countAtLeast(int $minimum, array $items, string $message): void
    {
        self::true(count($items) >= $minimum, $message);
    }
}