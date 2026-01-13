<?php

namespace App\Command;

use App\Entity\Area;
use App\Entity\Course;
use App\Service\DataReceiver\DataYamlReceiver;
use App\Service\EntityBuilder\EntityBuilder;
use App\Service\Factory\Factory;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;


class BuildCommand extends Command
{
    public function __construct(
        private DataYamlReceiver $data,
        private EntityBuilder $builder,
        private Factory $factory,
        private string $rootFolder,
    )
    {
        parent::__construct();
    }
  protected function configure(): void
  {
    $this
      ->setName('build')
      ->setDescription('Build a project files')
      ->addArgument('file', InputArgument::REQUIRED, 'File to build');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $name = $input->getArgument('file');

    $data = $this->data->getData($name);
    $part = $this->builder->buildPart($data[0]);

    $partPath = $this->factory->create('part', $part, $this->rootFolder);

    foreach ($part->getAreas()->getArrayCopy() as $area) {
        /** @var Area $area */
        $areaPath = $this->factory->create('area', $area, $partPath);
        /** @var Course $course */

        foreach ($area->getCourses()->getArrayCopy() as $course) {
            $this->factory->create('course', $course, $areaPath);
        }
    }
    return Command::SUCCESS;
  }
}
