<?php

namespace App\Service\Factory\Directory;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class Directory
{
    private string $partDirectory;
    public function __construct(
        private string $path
    )
    {

    }
    public function getPath(): string
    {
        return $this->path;
    }

    public function createDirectory(string $path): void
    {
        if(is_dir($path)){
            $this->deleteDirectory($path);
        }
        $result = mkdir($path);
        if($result === false){
            throw new \DomainException("Unable to create directory $path");
        }
    }
    private function deleteDirectory(string $path): void
    {
        $it = new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS);
        $files = new RecursiveIteratorIterator($it,
            RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($files as $file) {
            if ($file->isDir()){
                rmdir($file->getRealPath());
            } else {
                unlink($file->getRealPath());
            }
        }
        rmdir($path);
    }
}
