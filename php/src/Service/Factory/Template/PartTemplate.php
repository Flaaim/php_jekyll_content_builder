<?php

namespace App\Service\Factory\Template;

use App\Entity\EntityType;

class PartTemplate implements TemplateInterface
{
    public function get(): string
    {
        return 'part.md.twig';
    }
    public function support(EntityType $name): bool
    {
        return $name === EntityType::PART;
    }
}
