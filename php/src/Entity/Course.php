<?php

namespace App\Entity;

class Course
{
    public string $name;
    public string $slug;
    public string $cipher;
    public string $updatedAt;
    public string $forWhom;
    public string $countQuestions;
    public array $questions;

    public function __construct(
      string $name,
      string $slug,
      string $cipher,
      string $updatedAt,
      string $forWhom,
      string $countQuestions,
      array $questions
    )
    {
        $this->name = $name;
        $this->slug = $slug;
        $this->cipher = $cipher;
        $this->updatedAt = $updatedAt;
        $this->forWhom = $forWhom;
        $this->countQuestions = $countQuestions;
        $this->questions = $questions;
    }
}
