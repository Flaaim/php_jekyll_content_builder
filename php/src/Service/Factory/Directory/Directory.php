<?php

namespace App\Service\Factory\Directory;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class Directory implements IDirectory
{
    public function create(string $path, string $id): string
    {
        $fullPath = $path . DIRECTORY_SEPARATOR . $id;
        if(is_dir($fullPath)){
            $this->delete($fullPath);
        }
        $result = mkdir($fullPath);
        if($result === false){
            throw new \DomainException("Unable to create directory $fullPath");
        }
        return $fullPath;
    }
    public function delete(string $path): void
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
