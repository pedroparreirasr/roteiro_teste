<?php

declare(strict_types=1);

namespace AdiantiTestKit\Tests;

use AdiantiTestKit\AdiantiTestKit;
use AdiantiTestKit\Contracts\FormDriverInterface;
use AdiantiTestKit\Contracts\QueryDriverInterface;
use PHPUnit\Framework\TestCase;

final class AdiantiTestKitTest extends TestCase
{
    public function testCrudFlow(): void
    {
        $driver = new FakeFormDriver();

        $report = AdiantiTestKit::crud($driver)->run(
            ['nome' => 'Maria'],
            ['nome' => 'Maria Atualizada']
        );

        self::assertSame(
            [
                'Insercao concluida.',
                'Validacao de insercao concluida.',
                'Alteracao concluida.',
                'Exclusao concluida.',
            ],
            $report->steps()
        );
    }

    public function testFilterFlow(): void
    {
        $driver = new FakeQueryDriver();

        $report = AdiantiTestKit::filters($driver)->run(['nome' => 'Jo'], 1);

        self::assertSame(['Filtro executado com sucesso.'], $report->steps());
    }
}

final class FakeFormDriver implements FormDriverInterface
{
    /**
     * @var array<int, array<string, mixed>>
     */
    private array $rows = [];

    private int $nextId = 1;

    public function insert(array $data): mixed
    {
        $id = $this->nextId++;
        $this->rows[$id] = $data;

        return $id;
    }

    public function update(mixed $id, array $data): mixed
    {
        if (!isset($this->rows[(int) $id])) {
            return null;
        }

        $this->rows[(int) $id] = array_merge($this->rows[(int) $id], $data);

        return $id;
    }

    public function delete(mixed $id): void
    {
        unset($this->rows[(int) $id]);
    }

    public function findById(mixed $id): mixed
    {
        return $this->rows[(int) $id] ?? null;
    }
}

final class FakeQueryDriver implements QueryDriverInterface
{
    public function filter(array $filters): array
    {
        $rows = [
            ['id' => 1, 'nome' => 'Joao'],
            ['id' => 2, 'nome' => 'Jorge'],
            ['id' => 3, 'nome' => 'Maria'],
        ];

        if (!isset($filters['nome'])) {
            return $rows;
        }

        $needle = (string) $filters['nome'];

        return array_values(array_filter(
            $rows,
            static fn (array $row): bool => str_contains($row['nome'], $needle)
        ));
    }
}