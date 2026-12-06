<?php

namespace App\Importer\Readers;

use App\Importer\Exceptions\FileFormatException;
use App\Importer\Exceptions\SourceFileException;
use SplFileObject;

class CsvFileReader implements TabularReader
{

    private \SplFileObject $file;
    private array $columns;
    private const string SEPARATOR = ',';

    private function __construct(\SplFileObject $file, array $columns)
    {
        $this->file = $file;
        $this->columns = $columns;
    }

    public static function open(string $path): self
    {
        try {
            $file = new SplFileObject($path, 'r');
        } catch (\Throwable $e) {
            throw new SourceFileException(message: $path, code: $e->getCode(), previous: $e);
        }

        $file->setFlags(
            SplFileObject::READ_CSV
            | SplFileObject::READ_AHEAD
            | SplFileObject::SKIP_EMPTY
            | SplFileObject::DROP_NEW_LINE
        );

        $columns = $file->fgetcsv();
        if (!$columns) {
            throw new FileFormatException(message: $path);
        }
        foreach ($columns as $column) {
            if (!is_string($column) || $column === '') {
                throw new FileFormatException(message: $path);
            }
        }

        return new self($file, $columns);
    }

    public function columns(): array
    {
        return $this->columns;
    }

    public function getIterator(): \Iterator
    {
        while (!$this->file->eof()) {
            $row = $this->file->fgetcsv(self::SEPARATOR);
            yield array_combine($this->columns, $row);
        }
    }
}
