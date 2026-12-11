<?php
declare(strict_types=1);

namespace App\Tests;

use App\DTO\DocumentDTO;
use App\Interfaces\ValidationInterface;
use App\Services\ExecutionService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class ExecutionServiceTest extends TestCase
{
    private ValidationInterface&MockObject $first;
    private ValidationInterface&MockObject $second;

    protected function setUp(): void
    {
        $this->first = $this->createMock(ValidationInterface::class);
        $this->second = $this->createMock(ValidationInterface::class);
    }

    public function testRulesWithErrors(): void
    {
        $this->first->expects(self::once())->method('validate')->willReturn(['error A']);
        $this->second->expects(self::once())->method('validate')->willReturn(['error B']);

        $result = (new ExecutionService([$this->first, $this->second]))
            ->execute(new DocumentDTO(1, 1, 'x', []));

        $this->assertFalse($result->isValid());
        $this->assertSame(['error A', 'error B'], $result->errors);
    }

    public function testRulesWithOutErrors(): void
    {
        $this->first->expects(self::once())->method('validate')->willReturn([]);
        $this->second->expects(self::once())->method('validate')->willReturn([]);

        $result = (new ExecutionService([$this->first, $this->second]))
            ->execute(new DocumentDTO(1, 1, 'x', []));

        $this->assertTrue($result->isValid());
    }
}
