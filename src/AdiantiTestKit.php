<?php

declare(strict_types=1);

namespace AdiantiTestKit;

use AdiantiTestKit\Contracts\FormDriverInterface;
use AdiantiTestKit\Contracts\QueryDriverInterface;

final class AdiantiTestKit
{
    public static function crud(FormDriverInterface $driver): CrudTestRunner
    {
        return new CrudTestRunner($driver);
    }

    public static function filters(QueryDriverInterface $driver): FilterTestRunner
    {
        return new FilterTestRunner($driver);
    }
}