<?php

namespace Unit\Entity;

use App\Entity\Area;
use App\Entity\Course;
use PHPUnit\Framework\TestCase;

class CourseTest extends TestCase
{
    public function testSuccess(): void
    {
        $course = Course::create($this->getCourseData());

        self::assertEquals('Проверка знаний работников', $course->getName());
        self::assertEquals('ebp1770', $course->getId());
        self::assertEquals('ЭБП 1770.7', $course->getCipher());
        self::assertEquals('31.10.2025', $course->getUpdatedAt());
        self::assertEquals('Ответственные, Руководители', $course->getForWhom());
        self::assertEquals(98, $course->getCountQuestions());
        self::assertEquals(200.00, $course->getPrice());
        self::assertEquals('15bceb7f-6e59-4c5a-9676-445571e804e2', $course->getTicketId());
        self::assertEquals('Pdf', $course->getFormat());
        self::assertCount(0, $course->getChildren());
    }

    public function testEmpty(): void
    {
        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage('Course data should not be empty.');
        Course::create([]);
    }
    private function getCourseData(): array
    {
        return [
            'name' => 'Проверка знаний работников',
            'id' => 'ebp1770',
            'cipher' => 'ЭБП 1770.7',
            'updatedAt' => '31.10.2025',
            'forWhom' => 'Ответственные, Руководители',
            'countQuestions' => 98,
            'price' => 200.00,
            'ticket_id' => '15bceb7f-6e59-4c5a-9676-445571e804e2',
            'format' => 'Pdf',
            'approved' => 'some_url',
            'questions' => []
        ];
    }
}
