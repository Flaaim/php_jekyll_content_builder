<?php

namespace App\Service;

use App\Entity\Entity;
use App\Service\Factory\Factory;

class JekyllEntityTreeBuilder implements InterfaceEntityTreeBuilder
{
    public function __construct(
        private Factory $factory,
        private string $rootFolder
    )
    {
    }
    public function build(Entity $entity): void
    {
        $path = $this->factory->create(Entity::PART, $entity, $this->rootFolder);
        foreach ($entity->getChildren()->getArrayCopy() as $area) {
            $areaPath = $this->factory->create(Entity::AREA, $area, $path);
            /** @var Entity $area */
            foreach ($area->getChildren()->getArrayCopy() as $course) {
                $this->factory->create(Entity::COURSE, $course, $areaPath);
            }
        }
    }
}
