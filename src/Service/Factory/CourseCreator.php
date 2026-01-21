<?php

namespace App\Service\Factory;

use App\Entity\Entity;
use App\Entity\EntityType;
use App\Service\Factory\Directory\Directory;
use App\Service\Factory\Renderer\Renderer;
use App\Service\Factory\Writer\Writer;

class CourseCreator implements Creator
{
    public function __construct(
        private Renderer $renderer,
        private Writer $writer,
        private Directory $directory
    ){}
    public function create(EntityType $name, Entity $entity, string $path): string
    {
        $courseContent = $this->renderer->render($name, [
            'course' => $entity,
            'area' => $entity->getParent(),
            'part' => $entity->getParent()->getParent(),
        ]);
        $coursePath = $this->directory->create($path, $entity->getId());
        $this->writer->write($coursePath, $courseContent);
        return $coursePath;
    }

    public function supports(EntityType $name): bool
    {
        return $name === EntityType::COURSE;
    }
}
