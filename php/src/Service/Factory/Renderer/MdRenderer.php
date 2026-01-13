<?php

namespace App\Service\Factory\Renderer;

use App\Template;
use Twig\Environment;

class MdRenderer implements Renderer
{
    public function __construct(
        private Environment $twig,
        private Template $template
    )
    {

    }
    public function render(string $name, array $variables): string
    {
        return $this->twig->render($this->template->get($name), $variables);
    }
}
