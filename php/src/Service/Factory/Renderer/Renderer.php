<?php

namespace App\Service\Factory\Renderer;

use App\Entity\EntityType;

interface Renderer
{
    public function render(EntityType $name, array $variables): string;
}
