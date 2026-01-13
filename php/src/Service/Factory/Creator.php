<?php

namespace App\Service\Factory;

use App\Entity\Entity;

interface Creator
{
    public function create($name, Entity $entity, string $path): string;

    public function supports($name): bool;
}
