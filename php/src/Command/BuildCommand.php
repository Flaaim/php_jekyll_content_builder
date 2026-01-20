<?php

namespace App\Command;

use App\Entity\Area;
use App\Entity\Course;
use App\Entity\Part;
use App\Service\DataReceiver\DataYamlReceiver;
use App\Service\EntityBuilder\EntityBuilder;
use App\Service\Factory\Factory;
use App\Service\JekyllEntityTreeBuilder;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;


class BuildCommand extends Command
{
    public function __construct(
        private DataYamlReceiver $data,
        private JekyllEntityTreeBuilder $treeBuilder,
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
    $part = Part::create($data[0]);

    $this->treeBuilder->build($part);

    return Command::SUCCESS;
  }
}
