<?php

namespace App\Entity;

use ArrayObject;

class Course implements Entity
{
    private function __construct(
        private string $name,
        private string $id,
        private string $cipher,
        private string $updatedAt,
        private string $forWhom,
        private string $price,
        private string $ticket_id,
        private string $approved,
        private string $format,
        private int $countQuestions,
        private ArrayObject $questions,
        private ?Area $area = null,
    ){

    }

    public function getId(): string
    {
        return $this->id;
    }

    public static function create(array $data): self
    {
        return new self(
            $data['name'],
            $data['id'],
            $data['cipher'],
            $data['updatedAt'],
            $data['forWhom'],
            $data['price'],
            $data['ticket_id'],
            $data['approved'],
            $data['format'],
            $data['countQuestions'],
            new ArrayObject($data['questions']),
        );
    }

    public function setArea(Area $area): void
    {
        $this->area = $area;
    }

    public function getParent(): ?Entity
    {
       return $this->area;
    }
    public function getChildren(): ?ArrayObject
    {
        return $this->questions;
    }
}
