<?php

namespace Unit\Entity;

use App\Entity\Area;
use App\Entity\Part;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Part::class)]
class PartTest extends TestCase
{
    public function testSuccess(): void
    {
        $part = Part::create($this->getPartData());

        self::assertEquals(1, $part->getId());
        self::assertEquals('Энергетическая безопасность', $part->getName());
        self::assertEquals('Описание', $part->getDescription());
        self::assertEquals('energy', $part->getFile());
        self::assertCount(1, $part->getChildren());
    }

    public function testEmpty(): void
    {
        self::expectException(\InvalidArgumentException::class);
        self::expectExceptionMessage('Part data should not be empty.');
        Part::create([]);
    }
    public function testParent(): void
    {
        $part = Part::create($this->getPartData());
        self::assertNull($part->getParent());
        self::assertInstanceOf(Part::class, $part->getChildren()->getArrayCopy()[0]->getParent());
    }
    public function testChildren(): void
    {
        $part = Part::create($this->getPartData());
        self::assertInstanceOf(Area::class, $part->getChildren()->getArrayCopy()[0]);
    }
    private function getPartData(): array
    {
        return [
            'id' => 1,
            'name' => 'Энергетическая безопасность',
            'description' => 'Описание',
            'file' => 'energy',
            'areas' => [
                [
                    'name' => 'Проверка знаний работников электросетевых организаций',
                    'description' => 'Описание area',
                    'id' => 1,
                ]
            ]
        ];
    }

}
