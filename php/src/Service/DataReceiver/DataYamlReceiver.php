<?php

namespace App\Service\DataReceiver;

use Symfony\Component\Yaml\Yaml;

class DataYamlReceiver
{
    public function getData(string $path): array
    {
        return Yaml::parse(file_get_contents($path));
    }
}
