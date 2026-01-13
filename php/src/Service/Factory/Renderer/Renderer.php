<?php

namespace App\Service\Factory\Renderer;

interface Renderer
{
    public function render(string $name, array $variables): string;
}
