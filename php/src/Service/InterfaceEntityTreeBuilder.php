<?php

namespace App\Service;

use App\Entity\Entity;

interface InterfaceEntityTreeBuilder
{
    public function build(Entity $entity): void;
}
