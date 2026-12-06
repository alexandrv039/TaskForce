<?php

namespace App\Importer\Readers;

use App\Importer\Exceptions\FileFormatException;
use App\Importer\Exceptions\SourceFileException;

class JsonFileReader implements TabularReader
{

    private array $columns;
    private array $rows;

    private function __construct(array $rows, array $columns)
    {
        $this->rows = $rows;
        $this->columns = $columns;
    }

    public static function open(string $path): self
    {
        if (!$content = file_get_contents($path)) {
            throw new SourceFileException(message: $path);
        };

        $rows = json_decode($content, true);
        if (is_null($rows)) {
            throw new FileFormatException(message: $path);
        }

        $columns = array_keys($rows[0]);

        return new self($rows, $columns);
    }

    public function columns(): array
    {
        return $this->columns;
    }

    public function getIterator(): \Iterator
    {
        foreach ($this->rows as $row) {
            yield $row;
        }
    }
}
