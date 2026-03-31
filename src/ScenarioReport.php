<?php

declare(strict_types=1);

namespace AdiantiTestKit;

final class ScenarioReport
{
    /**
     * @var array<int, string>
     */
    private array $steps = [];

    public function add(string $step): void
    {
        $this->steps[] = $step;
    }

    /**
     * @return array<int, string>
     */
    public function steps(): array
    {
        return $this->steps;
    }
}