<?php

namespace Unit\Entity;

use App\Entity\Area;
use App\Entity\Course;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
#[CoversClass(Area::class)]
class AreaTest extends TestCase
{
    public function testSuccess(): void
    {
        $area = Area::create($this->getAreaData());

        self::assertEquals(1, $area->getId());
        self::assertEquals('Проверка знаний работников электросетевых организаций', $area->getName());
        self::assertEquals('Описание area', $area->getDescription());
        self::assertCount(1, $area->getChildren());
    }
    public function testEmpty(): void
    {
        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage('Area data should not be empty.');
        Area::create([]);
    }
    public function testParent(): void
    {
        $area = Area::create($this->getAreaData());
        self::assertNull($area->getParent());
        self::assertInstanceOf(Area::class, $area->getChildren()->getArrayCopy()[0]->getParent());
    }
    public function testChildren(): void
    {
        $area = Area::create($this->getAreaData());
        self::assertInstanceOf(Course::class, $area->getChildren()->getArrayCopy()[0]);
    }
    private function getAreaData(): array
    {
        return [
            'name' => 'Проверка знаний работников электросетевых организаций',
            'description' => 'Описание area',
            'id' => 1,
            'courses' => [
                [
                    'name' => 'Проверка знаний работников',
                    'id' => 'ebp1770',
                    'cipher' => 'ЭБП 1770.7',
                    'updatedAt' => '31.10.2025',
                    'forWhom' => 'Ответственные, Руководители, Специалисты (ИТР), Подготовка к аттестации в Энергонадзоре',
                    'countQuestions' => 98,
                    'price' => 200.00,
                    'ticket_id' => '15bceb7f-6e59-4c5a-9676-445571e804e2',
                    'format' => 'Pdf',
                    'approved' => 'some_url',
                    'questions' => []
                ]
            ]
        ];
    }
}
