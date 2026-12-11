<?php
declare(strict_types=1);

namespace App\Tests;

use App\DTO\DocumentDTO;
use App\Validators\DocumentSizeValidator;
use PHPUnit\Framework\TestCase;


final class DocumentSizeValidatorTest extends TestCase
{
    public function testSizePassesWithinLimit(): void
    {
        $this->assertSame([], (new DocumentSizeValidator(10))->validate($this->getDocument('short')));
    }

    public function testSizeOverLimit(): void
    {
        $this->assertCount(1, (new DocumentSizeValidator(3))->validate($this->getDocument('short')));
    }

    public function testSizeNegativeValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new DocumentSizeValidator(-2);
    }

    private function getDocument(string $content): DocumentDTO
    {
        return new DocumentDTO(1, 1, $content, []);
    }
}