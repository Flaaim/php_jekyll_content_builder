<?php

namespace App\Service\Factory;

use App\Entity\Entity;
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

    public function create($name, Entity $entity, string $path): string
    {
        $areaContent = $this->renderer->render('area', ['area' => $entity, 'part' => $entity->getParent()]);
        $areaPath = $this->directory->create($path, $entity->getId());
        $this->writer->write($areaPath, $areaContent);
        return $areaPath;
    }

    public function supports($name): bool
    {
        return $name === 'area';
    }
}
