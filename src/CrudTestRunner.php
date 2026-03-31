<?php

declare(strict_types=1);

namespace AdiantiTestKit;

use AdiantiTestKit\Contracts\FormDriverInterface;
use AdiantiTestKit\Support\Assert;

final class CrudTestRunner
{
    public function __construct(private readonly FormDriverInterface $driver)
    {
    }

    /**
     * @param array<string, mixed> $insertData
     * @param array<string, mixed> $updateData
     */
    public function run(array $insertData, array $updateData): ScenarioReport
    {
        $report = new ScenarioReport();

        $id = $this->driver->insert($insertData);
        Assert::notNull($id, 'Falha ao inserir registro: ID nao retornado.');
        $report->add('Insercao concluida.');

        $created = $this->driver->findById($id);
        Assert::notNull($created, 'Falha ao validar insercao: registro nao encontrado.');
        $report->add('Validacao de insercao concluida.');

        $this->driver->update($id, $updateData);
        $updated = $this->driver->findById($id);
        Assert::notNull($updated, 'Falha ao validar alteracao: registro nao encontrado apos update.');
        $report->add('Alteracao concluida.');

        $this->driver->delete($id);
        $deleted = $this->driver->findById($id);
        Assert::null($deleted, 'Falha ao validar exclusao: registro ainda existe.');
        $report->add('Exclusao concluida.');

        return $report;
    }
}