<?php

namespace App\Entity;


use ArrayObject;

interface Entity
{
    public static function create(array $data): Entity;
    public function getParent(): ?self;
    public function getChildren(): ?ArrayObject;


}
