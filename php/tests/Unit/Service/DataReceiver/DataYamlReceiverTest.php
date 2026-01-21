<?php

namespace Unit\Service\DataReceiver;

use App\Service\DataReceiver\DataYamlReceiver;
use PHPUnit\Framework\TestCase;

class DataYamlReceiverTest extends TestCase
{
    public function testSuccess(): void
    {
        $dataReceiver = new DataYamlReceiver();
        $data = $dataReceiver->getData($this->getTempYamlFile());
        self::assertIsArray($data);
        self::assertEquals([
            [
                'id' => 2,
                'name' => 'Энергетическая безопасность',
                'description' => 'Перечень областей аттестаций',
                'file' => 'energy',
                'areas' => [
                    [
                        'name' => 'Проверка знаний'
                    ]
                ]
            ]
        ], $data);
    }


    private function getTempYamlFile(): string
    {
        $temp_dir = sys_get_temp_dir();
        $file_name = 'temp_file.yml';
        $full_path = $temp_dir . DIRECTORY_SEPARATOR . $file_name;

        $yml_data = "- id: 2".PHP_EOL;
        $yml_data .= "  name: Энергетическая безопасность".PHP_EOL;
        $yml_data .= "  description: Перечень областей аттестаций".PHP_EOL;
        $yml_data .= "  file: energy".PHP_EOL;
        $yml_data .= "  areas:".PHP_EOL;
        $yml_data .= "   - name: Проверка знаний".PHP_EOL;

        file_put_contents($full_path, $yml_data);
        return $full_path;
    }
}
