<?php

declare(strict_types=1);

namespace AdiantiTestKit\Contracts;

interface FormDriverInterface
{
    /**
     * @param array<string, mixed> $data
     */
    public function insert(array $data): mixed;

    /**
     * @param array<string, mixed> $data
     */
    public function update(mixed $id, array $data): mixed;

    public function delete(mixed $id): void;

    public function findById(mixed $id): mixed;
}