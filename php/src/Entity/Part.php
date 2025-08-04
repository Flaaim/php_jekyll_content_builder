<?php

namespace App\Entity;

use ArrayObject;

class Part
{
    public string $id;
    public string $title;
    public string $description;
    public string $file;

    public ArrayObject $products;

    public function __construct(
        string $id,
        string $title,
        string $description,
        string $file,
        ArrayObject $products
    )
    {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->file = $file;
        $this->products = $products;
    }
    public function getProducts(): ArrayObject
    {
        return $this->products;
    }

}
