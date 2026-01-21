<?php

namespace App\Service;

use App\Entity\Entity;
use App\Entity\EntityType;
use App\Service\Factory\Factory;

class JekyllEntityTreeBuilderInterface implements EntityTreeBuilderInterface
{
    public function __construct(
        private Factory $factory,
        private string $rootFolder
    )
    {
    }
    public function build(Entity $entity): void
    {
        $path = $this->factory->create(EntityType::PART, $entity, $this->rootFolder);
        foreach ($entity->getChildren()->getArrayCopy() as $area) {
            $areaPath = $this->factory->create(EntityType::AREA, $area, $path);
            /** @var Entity $area */
            foreach ($area->getChildren()->getArrayCopy() as $course) {
                $this->factory->create(EntityType::COURSE, $course, $areaPath);
            }
        }
    }
}
