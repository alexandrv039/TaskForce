<?php

declare(strict_types=1);

namespace App\Importer;

use App\Importer\Factories\TabularReaderFactory;
use App\Importer\Mappers\RecordMapper;
use Illuminate\Database\Eloquent\Model;

/**
 * Класс отвечат за: порядок открытия, перевод строк, запись в БД
 */
final readonly class DataImporter
{
    public function __construct(private TabularReaderFactory $readerFactory) {}

    /**
     * @param class-string<Model> $modelClass
     */
    public function import(string $path, string $modelClass, RecordMapper $mapper): void
    {
        $reader = $this->readerFactory->open($path);

        $rows = [];
        foreach ($reader as $record) {
            $rows[] = $mapper->map($record);
        }

        $modelClass::query()->insert($rows);
    }
}
