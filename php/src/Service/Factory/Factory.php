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
    public function create(string $name, Entity $entity): void
    {
        foreach ($this->creators as $creator){
            if($creator->supports($name)){
                $creator->create($name, $entity);
                return;
            }
        }
        throw new \DomainException('Creator service cannot be created');
    }
}
