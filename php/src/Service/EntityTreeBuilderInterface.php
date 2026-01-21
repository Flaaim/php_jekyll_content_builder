<?php

namespace App\Service;

use App\Entity\Entity;

interface EntityTreeBuilderInterface
{
    public function build(Entity $entity): void;
}
