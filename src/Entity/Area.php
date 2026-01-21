<?php

namespace App\Entity;

use ArrayObject;
use Webmozart\Assert\Assert;

class Area implements Entity
{
    private ArrayObject $courses;
    private function __construct(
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
    public static function create(array $data): self
    {
        Assert::notEmpty($data, 'Area data should not be empty.');
        $area = new self(
            $data['name'],
            $data['description'],
            $data['id'],
        );

        if(!empty($data['courses'])) {
            foreach($data['courses'] as $course) {
                $course = Course::create($course);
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

    public function getChildren(): ?ArrayObject
    {
        return $this->courses;
    }
}
