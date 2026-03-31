<?php

declare(strict_types=1);

namespace AdiantiTestKit;

use AdiantiTestKit\Contracts\QueryDriverInterface;
use AdiantiTestKit\Support\Assert;

final class FilterTestRunner
{
    public function __construct(private readonly QueryDriverInterface $driver)
    {
    }

    /**
     * @param array<string, mixed> $filters
     */
    public function run(array $filters, int $minimumExpected = 1): ScenarioReport
    {
        $report = new ScenarioReport();

        $items = $this->driver->filter($filters);
        Assert::countAtLeast(
            $minimumExpected,
            $items,
            'Falha ao validar filtro: retorno menor que o esperado.'
        );

        $report->add('Filtro executado com sucesso.');

        return $report;
    }
}