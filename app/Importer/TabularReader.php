<?php

namespace App\Importer;

interface TabularReader
{
    public function columns(): array;

    public function getIterator(): \Iterator;
}
