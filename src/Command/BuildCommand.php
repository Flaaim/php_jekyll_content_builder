<?php

namespace App\Command;

use App\Entity\Part;
use App\Service\DataReceiver\DataYamlReceiver;
use App\Service\JekyllEntityTreeBuilderInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;


class BuildCommand extends Command
{
    public function __construct(
        private DataYamlReceiver                 $data,
        private JekyllEntityTreeBuilderInterface $treeBuilder,
        private string                           $data_root_folder,
    )
    {
        parent::__construct();
    }
  protected function configure(): void
  {
    $this
      ->setName('build')
      ->setDescription('Build a project files')
      ->addArgument('file', InputArgument::REQUIRED, 'Yaml file to build');
  }

  protected function execute(InputInterface $input, OutputInterface $output): int
  {
    $name = $input->getArgument('file');

    $path = $this->data_root_folder . DIRECTORY_SEPARATOR . $name;

    $data = $this->data->getData($path);

    $part = Part::create($data[0]);

    $this->treeBuilder->build($part);

    return Command::SUCCESS;
  }
}
