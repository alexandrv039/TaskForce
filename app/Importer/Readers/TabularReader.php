<?php

namespace App\Importer\Readers;

interface TabularReader extends \IteratorAggregate
{
    public function columns(): array;

    public function getIterator(): \Iterator;
}
