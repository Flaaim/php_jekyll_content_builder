<?php

namespace App\Service\Factory;

use App\Entity\Entity;
use App\Service\Factory\Renderer\Renderer;
use App\Service\Factory\Writer\Writer;

class AreaCreator implements Creator
{
    public function __construct(
        private Renderer $renderer,
        private Writer $writer,
    ){}

    public function create($name, Entity $entity): void
    {
        $areaContent = $this->renderer->render('area', ['area' => $entity, 'part' => $entity->getParent()]);
        $areaDirectory = $this->writer->createAreaDirectory($entity->getId());
        $this->writer->write($areaDirectory, $areaContent);
    }

    public function supports($name): bool
    {
        return $name === 'area';
    }
}
