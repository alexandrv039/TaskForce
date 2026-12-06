<?php

namespace App\Importer\Factories;

use App\Importer\Exceptions\FileFormatException;
use App\Importer\Readers\CsvFileReader;
use App\Importer\Readers\TabularReader;

class ExtensionReaderFactory implements TabularReaderFactory
{
    public function open(string $path): TabularReader {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {
            'csv' => CsvFileReader::open($path),
            default => throw new FileFormatException("Формат не поддерживается: $extension"),
        };
    }
}
