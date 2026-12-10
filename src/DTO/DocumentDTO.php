<?php
declare(strict_types = 1);

namespace App\DTO;

final class DocumentDTO {

    /**
     * @param array<string, string> $metadata
     */
    public function __construct(
       public readonly int $id,
       public readonly int $tenantId,
       public readonly string $content,
       public readonly array $metadata
    ) {
    }
}
