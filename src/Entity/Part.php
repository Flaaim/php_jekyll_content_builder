<?php

namespace App\Entity;


use ArrayObject;
use Webmozart\Assert\Assert;

class Part implements Entity
{
    private ArrayObject $areas;
    private function __construct(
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
    public static function create(array $data): self
    {
        Assert::notEmpty($data, 'Part data should not be empty.');
        $part = new self(
          $data['id'],
          $data['name'],
          $data['description'],
          $data['file'],
        );

        if(!empty($data['areas'])) {
            foreach($data['areas'] as $area) {
                $area = Area::create($area);
                $part->areas->append($area);
                $area->setPart($part);
            }
        }

        return $part;
    }

    public function getParent(): ?Entity
    {
        return null;
    }

    public function getChildren(): ?ArrayObject
    {
        return $this->areas;
    }
}
