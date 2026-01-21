<?php

namespace App\Entity;

use ArrayObject;
use Webmozart\Assert\Assert;

class Course implements Entity
{
    private function __construct(
        private string $name,
        private string $id,
        private string $cipher,
        private string $updatedAt,
        private string $forWhom,
        private float  $price,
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
    public function getName(): string
    {
        return $this->name;
    }
    public function getCipher(): string
    {
        return $this->cipher;
    }
    public function getForWhom(): string
    {
        return $this->forWhom;
    }
    public function getPrice(): float
    {
        return $this->price;
    }
    public function getTicketId(): string
    {
        return $this->ticket_id;
    }
    public function getApproved(): string
    {
        return $this->approved;
    }
    public function getFormat(): string
    {
        return $this->format;
    }
    public function getCountQuestions(): int
    {
        return $this->countQuestions;
    }
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
    public static function create(array $data): self
    {
        Assert::notEmpty($data, 'Course data should not be empty.');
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
