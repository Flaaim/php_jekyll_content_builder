<?php

namespace App\Service\Factory;

use App\Entity\Entity;

class Factory
{
    /** @var Creator[] array */
    private array $creators;
    public function __construct(array $creators = [])
    {
        $this->creators = $creators;
    }
    public function create(string $name, Entity $entity, string $path): string
    {
        foreach ($this->creators as $creator){
            if($creator->supports($name)){
                return $creator->create($name, $entity, $path);
            }
        }
        throw new \DomainException('Creator service cannot be created');
    }
}
