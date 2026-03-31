<?php

declare(strict_types=1);

namespace AdiantiTestKit\Contracts;

interface QueryDriverInterface
{
    /**
     * @param array<string, mixed> $filters
     * @return array<int, mixed>
     */
    public function filter(array $filters): array;
}