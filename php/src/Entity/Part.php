<?php

namespace App\Entity;


use ArrayObject;

class Part implements Entity
{
    private ArrayObject $areas;
    public function __construct(
        private string $id,
        private string $name,
        private string $description,
        private string $file,
    )
    {
        $this->areas = new ArrayObject();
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
    public function getFile(): string
    {
        return $this->file;
    }
    public function getAreas(): ArrayObject
    {
        return $this->areas;
    }
    public static function fromArray(array $data): self
    {
        $part = new self(
          $data['id'],
          $data['name'],
          $data['description'],
          $data['file'],
        );

        if(!empty($data['areas'])) {
            foreach($data['areas'] as $area) {
                $area = Area::fromArray($area);
                $part->areas->append($area);

                $area->setPart($part);
            }
        }

        return $part;
    }

    public function getParent(): ?self
    {
        return null;
    }
}
