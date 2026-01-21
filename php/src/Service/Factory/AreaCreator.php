<?php

namespace App\Service\Factory;

use App\Entity\Entity;
use App\Entity\EntityType;
use App\Service\Factory\Directory\Directory;
use App\Service\Factory\Renderer\Renderer;
use App\Service\Factory\Writer\Writer;

class AreaCreator implements Creator
{
    public function __construct(
        private Renderer $renderer,
        private Writer $writer,
        private Directory $directory
    ){}

    public function create(EntityType $name, Entity $entity, string $path): string
    {
        $areaContent = $this->renderer->render($name, ['area' => $entity, 'part' => $entity->getParent()]);
        $areaPath = $this->directory->create($path, $entity->getId());
        $this->writer->write($areaPath, $areaContent);
        return $areaPath;
    }

    public function supports(EntityType $name): bool
    {
        return $name === EntityType::AREA;
    }
}
