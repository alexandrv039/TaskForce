<?php

namespace App\Importer;

use App\Importer\Exceptions\SourceFileException;
use Illuminate\Support\Collection;
use SplFileObject;

class CsvFileReader implements TabularReader
{

    private \SplFileObject $file;
    private array $columns;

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

        $columns = $file->fgetcsv();

        return new self($file, $columns);
    }

    public function columns(): array
    {
        return $this->columns;
    }

    public function getIterator(): \Iterator
    {
        while (!$this->file->eof()) {
            $string = $this->file->fgetcsv();
            yield array_combine($this->columns, explode(',', $string));
        }
    }
}
