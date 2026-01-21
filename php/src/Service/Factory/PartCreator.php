<?php

namespace App\Service\Factory;

use App\Entity\Entity;
use App\Entity\EntityType;
use App\Service\Factory\Directory\Directory;
use App\Service\Factory\Renderer\Renderer;
use App\Service\Factory\Writer\Writer;

class PartCreator implements Creator
{
    public function __construct(
        private Renderer $renderer,
        private Writer $writer,
        private Directory $directory
    ){}
    public function create(EntityType $name, Entity $entity, string $path): string
    {
        $partContent = $this->renderer->render($name, ['part' => $entity]);
        $partPath = $this->directory->create($path, $entity->getId());
        $this->writer->write($partPath, $partContent);
        return $partPath;
    }
    public function supports(EntityType $name): bool
    {
        return $name === EntityType::PART;
    }
}
