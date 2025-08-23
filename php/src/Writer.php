<?php

namespace App;

use App\Entity\Course;
use App\Entity\Part;
use App\Entity\Product;
use App\Interface\Extension;
use App\Interface\IWriter;
use Twig\Environment;

class Writer implements IWriter
{
    private Environment $twig;
    private Template $template;
    private Dir $dir;
    private Part $part;
    private Extension $extension;
    public function __construct(Part $part, Environment $twig, Template $template, Dir $dir, Extension $extension)
    {
        $this->part = $part;
        $this->twig = $twig;
        $this->template = $template;
        $this->dir = $dir;
        $this->extension = $extension;
    }
    public function render(): void
    {
        if(!$this->dir->isDirInit()){
            $this->dir->init();
        }
        $partPath = $this->renderPart();
        foreach ($this->part->getProducts() as $product) {
            $productPath = $this->renderProducts($partPath, $product);
            foreach ($product->courses as $course) {
                $this->renderCourses($productPath, $course, $product);
            }
        }
    }

    private function renderPart(): string
    {
        $partPath = $this->dir->makeDir($this->part->id);
        $filename = $this->getFullFilename($partPath, 'index');
        $markdown = $this->twig->render($this->template->get('part'), ['part' => $this->part]);
        $this->writeFile($filename, $markdown);
        return $partPath;
    }
    private function renderProducts(string $partPath, Product $product): string
    {
        $productPath = $this->dir->makeDir($product->id, $partPath);
        $filename = $this->getFullFilename($productPath, 'index');

        $markdown = $this->twig->render($this->template->get('product'), [
            'product' => $product,
            'part' => $this->part
        ]);
        $this->writeFile($filename, $markdown);

        return $productPath;
    }
    public function renderCourses(string $productPath, Course $course, Product $product): void
    {
        $coursePath = $this->dir->makeDir($course->slug, $productPath);
        $filename = $this->getFullFilename($coursePath, 'index');
        $markdown = $this->twig->render($this->template->get('course'), [
            'course' => $course,
            'product' => $product,
            'part' => $this->part
        ]);
        $this->writeFile($filename, $markdown);
    }
    private function getFullFilename(string $sectionPath, string $slug): string
    {
        return $sectionPath. '/'. $slug . $this->extension->get();
    }
    public function writeFile(string $filename, string $markdown): void
    {
        $result = file_put_contents($filename, $markdown);
        if($result === false){
            throw new \DomainException("Cannot write file '$filename'.");
        }
    }

}
