<?php

namespace App\Service\EntityBuilder;

use App\Entity\Area;
use App\Entity\Course;
use App\Entity\Part;

class EntityBuilder extends Builder
{
    public function buildPart(array $data): Part
    {
        return Part::fromArray($data);
    }

    public function buildArea(array $data): Area
    {
        return Area::fromArray($data);
    }

    public function buildCourse(array $data): Course
    {
        // TODO: Implement buildCourse() method.
    }
}
