<?php

namespace App\Service\EntityBuilder;

use App\Entity\Area;
use App\Entity\Course;
use App\Entity\Part;

abstract class Builder
{
    abstract public function buildPart(array $data): Part;
    abstract public function buildArea(array $data): Area;
    abstract public function buildCourse(array $data): Course;
}
