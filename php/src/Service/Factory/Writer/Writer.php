<?php

namespace App\Service\Factory\Writer;


class Writer implements IWriter
{
    public function write(string $filePath, string $content): void
    {
        $result = file_put_contents(
            $filePath . DIRECTORY_SEPARATOR . 'index.md',
            $content
        );
        if($result === false){
            throw new \DomainException("Cannot write file.");
        }
    }
}
