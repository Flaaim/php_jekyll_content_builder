<?php

namespace App\Entity;

class Course implements Entity
{
    public function __construct(
        private string $name,
        private string $id,
        private string $cipher,
        private string $updatedAt,
        private string $forWhom,
        private string $price,
        private string $ticket_id,
        private string $approved,
        private ?Area $area = null,
    ){}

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
    public function getUpdatedAt(): string
    {
        return $this->updatedAt;
    }
    public function getForWhom(): string
    {
        return $this->forWhom;
    }
    public function getPrice(): string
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
    public function getArea(): ?Area
    {
        return $this->area;
    }
    public static function fromArray(array $data): self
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
}
