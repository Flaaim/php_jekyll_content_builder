<?php

namespace App\Entity;


interface Entity
{
    public function getId(): string;

    public function getParent(): ?self;

}
