<?php
declare(strict_types=1);

namespace App\Tests;

use App\DTO\DocumentDTO;
use App\Validators\MetaDataValidator;
use PHPUnit\Framework\TestCase;

final class MetaDataValidatorTest extends TestCase
{
    public function testEmptyMetaData(): void
    {
        $this->assertSame([], (new MetaDataValidator([]))->validate($this->getDocument()));
    }

    public function testKeywordExist(): void
    {
        $this->assertSame([], (new MetaDataValidator(['keyword']))->validate($this->getDocument()));
    }

    public function testKeywordsNotExist(): void
    {
        $this->assertCount(2, (new MetaDataValidator(['key', 'word']))->validate($this->getDocument()));
    }

    private function getDocument(): DocumentDTO
    {
        return new DocumentDTO(1, 1, '', ['keyword' => 'present']);
    }
}