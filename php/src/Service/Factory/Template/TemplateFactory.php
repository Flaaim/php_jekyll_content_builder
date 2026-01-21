<?php

namespace App\Service\Factory\Template;

use App\Entity\EntityType;
use Twig\Loader\FilesystemLoader;

class TemplateFactory
{
    private array $templates = [];
    public function __construct(FilesystemLoader $loader, array $templates)
    {
        if (empty($templates)) {
            throw new \DomainException("Templates cannot be empty");
        }
        foreach ($templates as $template) {
            /** @var TemplateInterface $template */
            if(!$loader->exists($template->get())) {
                throw new \DomainException("Template '{$template->get()}' does not exist");
            }
        }
        $this->templates = $templates;
    }

    public function get(EntityType $name): string
    {
        foreach ($this->templates as $template) {
            if ($template->support($name)) {
                return $template->get();
            }
        }
    }
}
