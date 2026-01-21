<?php

namespace App\Service\Factory\Template;

use App\Entity\EntityType;

interface TemplateInterface
{
    public function get(): string;
    public function support(EntityType $name): bool;
}
