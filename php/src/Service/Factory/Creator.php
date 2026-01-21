<?php

namespace App\Service\Factory;

use App\Entity\Entity;
use App\Entity\EntityType;

interface Creator
{
    public function create(EntityType $name, Entity $entity, string $path): string;

    public function supports(EntityType $name): bool;
}
