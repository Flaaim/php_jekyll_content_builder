<?php

namespace App\Service\DataReceiver;

use Symfony\Component\Yaml\Yaml;

class DataYamlReceiver
{
    public function __construct(private string $root)
    {}
    public function getData(string $name): mixed
    {
        $pathFile = $this->root. DIRECTORY_SEPARATOR . $name;
        return Yaml::parse(file_get_contents($pathFile));
    }
}
