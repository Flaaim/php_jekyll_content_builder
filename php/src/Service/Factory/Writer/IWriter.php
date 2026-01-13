<?php

namespace App\Service\Factory\Writer;



interface IWriter
{
    public function write(string $filePath, string $content): void;
}
