<?php

namespace App\Service\Factory\Template;

use App\Entity\EntityType;

class CourseTemplate implements TemplateInterface
{
    public function get(): string
    {
        return 'course.md.twig';
    }

    public function support(EntityType $name): bool
    {
        return $name === EntityType::COURSE;
    }
}
