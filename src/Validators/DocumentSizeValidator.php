<?php
declare(strict_types=1);

namespace App\Validators;

use App\DTO\DocumentDTO;
use App\Interfaces\ValidationInterface;


final class DocumentSizeValidator implements ValidationInterface
{
    public function __construct(
        public readonly int $limit
    )
    {
        if ($this->limit < 0) {
            throw new \InvalidArgumentException('Limit must be 0 or greater');
        }
    }

    /**
     * @return array<int, string>
     */
    public function validate(DocumentDTO $documentDTO): array
    {
        if (mb_strlen($documentDTO->content) > $this->limit) {
            return [sprintf('Out Of Limit, max Size: %d', $this->limit)];
        }
        return [];
    }
}