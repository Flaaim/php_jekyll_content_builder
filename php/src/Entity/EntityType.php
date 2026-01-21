<?php

namespace App\Entity;

enum EntityType: string
{
    case PART = 'part';
    case AREA = 'area';
    case COURSE = 'course';
}
