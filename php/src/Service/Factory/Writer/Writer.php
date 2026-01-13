<?php

namespace App\Service\Factory\Writer;

use App\Service\Factory\Directory\Directory;

class Writer implements IWriter
{
    private string $partDirectory;
    private string $areaDirectory;

    public function __construct(
        private Directory $directory,
    )
    {}

    public function createPartDirectory(string $id): string
    {
       $partPath = $this->directory->getPath() . DIRECTORY_SEPARATOR .  $id;
       $this->directory->createDirectory($partPath);
       $this->partDirectory = $partPath;
       return $partPath;
    }

    public function createAreaDirectory(string $id): string
    {
        $areaPath = $this->partDirectory . DIRECTORY_SEPARATOR . $id;
        $this->directory->createDirectory($areaPath);
        $this->areaDirectory = $areaPath;
        return $areaPath;
    }
    public function createCourseDirectory(string $id): string
    {
        $coursePath = $this->areaDirectory . DIRECTORY_SEPARATOR . $id;
        $this->directory->createDirectory($coursePath);
        return $coursePath;
    }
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
