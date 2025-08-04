<?php

namespace App\Entity;

use ArrayObject;

class Product
{
    public string $name;
    public string $description;
    public string $id;
    public ArrayObject $courses;
    public function __construct(string $name, string $description, string $id, ArrayObject $courses)
    {
        $this->name = $name;
        $this->description = $description;
        $this->id = $id;
        $this->courses = $courses;
    }

}
