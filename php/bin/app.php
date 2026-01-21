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
use App\Service\Factory\Template\TemplateMap;
use App\Service\Factory\Writer\Writer;
use App\Service\JekyllEntityTreeBuilder;
use App\Template;
use Symfony\Component\Console\Application;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

$application = new Application();
$loader = new FilesystemLoader(dirname(__DIR__, 1) . '/templates');
$config = require __DIR__ . '/../config/config.php';

$renderer = new MdRenderer(
    new Environment($loader),
    new TemplateMap($loader, [
        EntityType::PART->value => 'part.md.twig',
        EntityType::AREA->value => 'area.md.twig',
        EntityType::COURSE->value => 'course.md.twig',
    ]
));

$writer = new Writer();

$directory = new \App\Service\Factory\Directory\Directory();

$factory = new Factory([
    new PartCreator($renderer, $writer, $directory),
    new AreaCreator($renderer, $writer, $directory),
    new CourseCreator($renderer, $writer, $directory),
]);

$application->add(new BuildCommand(
    new DataYamlReceiver(__DIR__ . '/../../frontend/_data'),
    new JekyllEntityTreeBuilder($factory, $config['root_folder']),
));

$application->run();
