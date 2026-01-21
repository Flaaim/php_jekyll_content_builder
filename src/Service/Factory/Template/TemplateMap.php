<?php

namespace App\Service\Factory\Template;

use App\Entity\EntityType;
use Twig\Loader\FilesystemLoader;

class TemplateMap
{
    public function __construct(
        private FilesystemLoader $loader,
        private array $map
    )
    {
        foreach ($this->map as $template) {
            if(!$this->loader->exists($template)) {
                throw new \DomainException("Template '{$template}' does not exist");
            }
        }
    }

    public function get(EntityType $type): string
    {
        return $this->map[$type->value]
            ?? throw new \DomainException("Template for {$type->value} not found");
    }
}
