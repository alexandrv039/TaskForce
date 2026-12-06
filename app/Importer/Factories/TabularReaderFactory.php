<?php

declare(strict_types=1);

namespace App\Importer\Factories;

use App\Importer\Readers\TabularReader;

interface TabularReaderFactory
{
    public function open(string $path): TabularReader;
}
