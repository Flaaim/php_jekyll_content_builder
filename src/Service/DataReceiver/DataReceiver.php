<?php

namespace App\Service\DataReceiver;

interface DataReceiver
{
    public function getData(string $path): array;
}
