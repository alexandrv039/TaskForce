<?php

namespace Tests\Unit\Importer\Readers;

use App\Importer\Exceptions\SourceFileException;
use App\Importer\Readers\CsvFileReader;
use PHPUnit\Framework\TestCase;

class CsvFileReaderTest extends TestCase
{
    public function test_csv_file_reader_uses_header_as_keys(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'csv');
        file_put_contents($path, "name,icon\nКурьерские услуги,courier\nУборка,clean\n");

        $reader = CsvFileReader::open($path);

        $this->assertSame(['name', 'icon'], $reader->columns());
        $this->assertSame([
            ['name' => 'Курьерские услуги', 'icon' => 'courier'],
            ['name' => 'Уборка', 'icon' => 'clean'],
        ], iterator_to_array($reader->getIterator()));
    }

    public function test_csv_file_reader_open_not_exists()
    {
        $this->expectException(SourceFileException::class);
        CsvFileReader::open('../../database/initialization/categories2.csv');
    }
}
