<?php

namespace App\Importer;

use App\Importer\Exceptions\FileFormatException;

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
