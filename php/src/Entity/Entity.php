<?php

namespace App\Entity;


use ArrayObject;

interface Entity
{
    public const PART = 'part';
    public const AREA = 'area';
    public const COURSE = 'course';
    public static function create(array $data): Entity;
    public function getId(): string;
    public function getParent(): ?self;
    public function getChildren(): ?ArrayObject;


}
