<?php

namespace App\Entity;

use ArrayObject;

class Area implements Entity
{
    private ArrayObject $courses;
    public function __construct(
        private string $name,
        private string $description,
        private string $id,
        private ?Part $part = null,
    )
    {
        $this->courses = new ArrayObject();
    }
    public function getId(): string
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getDescription(): string
    {
        return $this->description;
    }
    public function getPart(): ?Part
    {
        return $this->part;
    }
    public function getCourses(): ArrayObject
    {
        return $this->courses;
    }
    public static function fromArray(array $data): self
    {
        $area = new self(
            $data['name'],
            $data['description'],
            $data['id'],
        );

        if(!empty($data['courses'])) {
            foreach($data['courses'] as $course) {
                $course = Course::fromArray($course);
                $area->courses->append($course);

                $course->setArea($area);
            }
        }
        return $area;
    }
    public function setPart(Part $part): void
    {
        $this->part = $part;
    }

    public function getParent(): ?Entity
    {
        return $this->part;
    }
}
