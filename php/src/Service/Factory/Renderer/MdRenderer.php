<?php

namespace App\Service\Factory\Renderer;

use App\Entity\EntityType;
use App\Service\Factory\Template\TemplateMap;
use Twig\Environment;

class MdRenderer implements Renderer
{
    public function __construct(
        private Environment $twig,
        private TemplateMap $template
    )
    {

    }
    public function render(EntityType $name, array $variables): string
    {
        return $this->twig->render(
            $this->template->get($name),
            $variables
        );
    }
}
