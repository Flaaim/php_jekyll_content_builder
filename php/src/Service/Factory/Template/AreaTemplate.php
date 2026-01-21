<?php

namespace App\Service\Factory\Template;

use App\Entity\EntityType;

class AreaTemplate implements TemplateInterface
{

    public function get(): string
    {
        return 'area.md.twig';
    }

    public function support(EntityType $name): bool
    {
        return $name === EntityType::AREA;
    }
}
