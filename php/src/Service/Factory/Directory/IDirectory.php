<?php

namespace App\Service\Factory\Directory;

interface IDirectory
{
    public function create(string $path, string $id): string;
    public function delete(string $path): void;
}
