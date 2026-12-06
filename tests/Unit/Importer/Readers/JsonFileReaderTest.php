<?php

namespace Tests\Unit\Importer\Readers;

use App\Importer\Exceptions\SourceFileException;
use App\Importer\Readers\CsvFileReader;
use App\Importer\Readers\JsonFileReader;
use PHPUnit\Framework\TestCase;

class JsonFileReaderTest extends TestCase
{
    public function test_reader_uses_header_as_keys(): void
    {
        $fileData = [
            [
                'name' => 'Курьерские услуги',
                'icon' => 'courier'
            ],
            [
                'name' => 'Уборка',
                'icon' => 'clean'
            ]
        ];

        $path = tempnam(sys_get_temp_dir(), 'json');
        file_put_contents($path, json_encode($fileData, JSON_UNESCAPED_UNICODE));

        $reader = JsonFileReader::open($path);

        $this->assertSame(['name', 'icon'], $reader->columns());
        $this->assertSame($fileData, iterator_to_array($reader->getIterator()));
    }

    public function test_csv_file_reader_open_not_exists()
    {
        $this->expectException(SourceFileException::class);
        JsonFileReader::open('../../database/initialization/categories2.json');
    }
}
