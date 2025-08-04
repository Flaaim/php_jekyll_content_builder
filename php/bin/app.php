#!/usr/bin/env php
<?php

declare(strict_types=1);


require dirname(__DIR__, 1) . '/vendor/autoload.php';

use App\Data;
use App\Entity\Base;
use App\Entity\Course;
use App\Template;use Symfony\Component\Console\Application;
use Twig\Loader\FilesystemLoader;

$application = new Application();
$loader = new FilesystemLoader(dirname(__DIR__, 1) . '/templates');

$application->add(new \App\Commands\BuildCommand(
    new Data(),
    new Twig\Environment($loader),
    new Template($loader, [
        'part' => 'part.md.twig',
        'product' => 'product.md.twig',
        'course' => 'course.md.twig',
    ])
));

$application->run();
