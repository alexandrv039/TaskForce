<?php

namespace Tests\Unit\Importer;

use App\Helpers\DataImporter;
use App\Importer\Exceptions\SourceFileException;
use App\Importer\Readers\CsvFileReader;
use App\Models\Category;
use PHPUnit\Framework\TestCase;

class DataImporterTest extends TestCase
{

    public function test_current_status_returns_status_from_constructor(): void
    {

        $data = DataImporter::from('../../database/initialization/categories.csv')->getDataForModel(Category::class);
        $this->assertNotEmpty($data);

    }

}
