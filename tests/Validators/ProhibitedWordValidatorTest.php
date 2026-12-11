<?php
declare(strict_types=1);

namespace App\Tests;

use App\DTO\DocumentDTO;
use App\Validators\ProhibitedWordValidator;
use PHPUnit\Framework\TestCase;

;

final class ProhibitedWordValidatorTest extends TestCase
{
    public function testEmptyProhibitedWords(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new ProhibitedWordValidator([' ']);
    }

    public function testNoPresentProhibitedWords(): void
    {
        $this->assertSame([], (new ProhibitedWordValidator([]))->validate($this->getDocument('some content')));
    }

    public function testPresentProhibitedWords(): void
    {
        $this->assertCount(1, (new ProhibitedWordValidator(['spam']))->validate($this->getDocument('some spam')));
    }

    public function testNotPresentProhibitedWords(): void
    {
        $this->assertSame([], (new ProhibitedWordValidator(['spam']))->validate($this->getDocument('the best spa')));
    }


    private function getDocument(string $content): DocumentDTO
    {
        return new DocumentDTO(1, 1, $content, []);
    }
}