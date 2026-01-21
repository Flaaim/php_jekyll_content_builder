<?php

namespace App\Service\Factory;

use App\Entity\Entity;
use App\Entity\EntityType;

class Factory
{
    /** @var array<Creator> */
    private array $creators;
    public function __construct(array $creators = [])
    {
        $this->creators = $creators;
    }
    public function create(EntityType $name, Entity $entity, string $path): string
    {
        foreach ($this->creators as $creator){
            if($creator->supports($name)){
                return $creator->create($name, $entity, $path);
            }
        }
        throw new \DomainException('Creator service cannot be created');
    }
}
