<?php

declare(strict_types=1);

namespace App\Importer;

interface TabularReaderFactory
{
    public function open(string $path): TabularReader;
}
