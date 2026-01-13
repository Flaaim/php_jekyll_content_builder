<?php

namespace App\Service\Factory;

use App\Entity\Entity;
use App\Service\Factory\Renderer\Renderer;
use App\Service\Factory\Writer\Writer;

class PartCreator implements Creator
{
    public function __construct(
        private Renderer $renderer,
        private Writer $writer,
    ){}
    public function create($name, Entity $entity): void
    {
        $partContent = $this->renderer->render($name, ['part' => $entity]);
        $partDirectory = $this->writer->createPartDirectory($entity->getId());
        $this->writer->write($partDirectory, $partContent);
    }
    public function supports($name): bool
    {
        return $name === 'part';
    }
}
