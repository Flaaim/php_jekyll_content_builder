<?php

namespace App\Command;

use App\Data;
use App\Dir;
use App\Entity\Course;
use App\Entity\Extensions\Md;
use App\Entity\Part;
use App\Entity\Product;
use App\Template;
use App\Writer;
use ArrayObject;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Yaml\Yaml;
use Twig\Environment;

class BuildCommand extends Command
{
    private Data $data;
    private Template $template;
    private Environment $twig;

    public function __construct(Data $data, Environment $twig, Template $template)
    {
        parent::__construct();
        $this->data = $data;
        $this->template = $template;
        $this->twig = $twig;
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

    $file = $this->data->get($name);
    $content = $this->data->read($file);
    $parseData = Yaml::parse($content);


    $products = new ArrayObject(
      array_map(
          function ($product) {
              return new Product(
                  $product['name'],
                  $product['description'],
                  $product['id'],
                  new ArrayObject(
                      array_map(function ($course) {
                          return new Course(
                              $course['name'],
                              $course['slug'],
                              $course['cipher'],
                              $course['updatedAt'],
                              $course['forWhom'],
                              $course['countQuestions'],
                              $course['questions'],
                              $course['ticket_id'] ?? null,
                          );
                      }, $product['courses'])
                  )
              );
          }, $parseData[0]['products']
      )
    );

    $part = new Part(
      $parseData[0]['id'],
      $parseData[0]['title'],
      $parseData[0]['description'],
      $parseData[0]['file'],
      $products
    );
    $writer = new Writer($part, $this->twig, $this->template, new Dir(), new Md());
    $writer->render();
    $output->writeln("<info>Building file $name</info>");
    return Command::SUCCESS;
  }
}
