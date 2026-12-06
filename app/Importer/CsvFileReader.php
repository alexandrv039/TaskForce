<?php

namespace App\Importer;

use Illuminate\Support\Collection;

class CsvFileReader implements TabularReader
{

    public function columns(): array
    {
        return [];
    }

    public function getIterator(): \Iterator
    {
        return (new Collection())->getIterator();
    }
}
