#!/usr/bin/env php
<?php

declare(strict_types=1);

require dirname(__DIR__, 1) . '/vendor/autoload.php';

use App\Command\BuildCommand;
use App\Service\DataReceiver\DataYamlReceiver;
use App\Service\EntityBuilder\EntityBuilder;
use App\Service\Factory\AreaCreator;
use App\Service\Factory\CourseCreator;
use App\Service\Factory\Factory;
use App\Service\Factory\PartCreator;
use App\Service\Factory\Renderer\MdRenderer;
use App\Service\Factory\Writer\Writer;
use App\Template;
use Symfony\Component\Console\Application;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$application = new Application();
$loader = new FilesystemLoader(dirname(__DIR__, 1) . '/templates');

$builder = new EntityBuilder();

$renderer = new MdRenderer(
    new Environment($loader),
    new Template($loader,
    [
        'part' => 'part.md.twig',
        'area' => 'area.md.twig',
        'course' => 'course.md.twig',
    ]
));

$writer = new Writer(
    new \App\Service\Factory\Directory\Directory(__DIR__. '/../../frontend/entity'),
);


$factory = new Factory([
    new PartCreator($renderer, $writer),
    new AreaCreator($renderer, $writer),
    new CourseCreator($renderer, $writer),
]);

$application->add(new BuildCommand(
    new DataYamlReceiver(__DIR__ . '/../../frontend/_data'),
    $builder,
    $factory,
));

$application->run();
