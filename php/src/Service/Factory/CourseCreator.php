<?php

namespace App\Service\Factory;

use App\Entity\Entity;
use App\Service\Factory\Renderer\Renderer;
use App\Service\Factory\Writer\Writer;

class CourseCreator implements Creator
{
    public function __construct(
        private Renderer $renderer,
        private Writer $writer,
    ){}
    public function create($name, Entity $entity): void
    {
        $courseContent = $this->renderer->render('course', [
            'course' => $entity,
            'area' => $entity->getParent(),
            'part' => $entity->getParent()->getParent(),
        ]);
        $courseDirectory = $this->writer->createCourseDirectory($entity->getId());
        $this->writer->write($courseDirectory, $courseContent);
    }

    public function supports($name): bool
    {
        return $name === 'course';
    }
}
