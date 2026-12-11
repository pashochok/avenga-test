<?php
declare(strict_types=1);

namespace App\Tests;

use App\Validators\DocumentSizeValidator;
use App\Validators\DocumentValidatorFactory;
use PHPUnit\Framework\TestCase;


final class DocumentValidatorFactoryTest extends TestCase
{
    public function testFactoryBuildsSuccess(): void
    {
        $rules = (new DocumentValidatorFactory([
            'DocumentSize' => 100,
            'ProhibitedWord' => ['spam'],
        ]))->build();

        $this->assertCount(2, $rules);
        $this->assertInstanceOf(DocumentSizeValidator::class, $rules[0]);
    }

    public function testFactoryBuildsFalse(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new DocumentValidatorFactory([
            'DocuSize' => 100,
            'ProhibitedWord' => ['spam'],
        ]))->build();
    }
}