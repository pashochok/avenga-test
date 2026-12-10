<?php
declare(strict_types=1);

namespace App\Validators;

use App\DTO\DocumentDTO;
use App\Interfaces\ValidationInterface;

final class MetaDataValidator implements ValidationInterface
{
    /**
     * @param array<string> $metaWords
     */
    public function __construct(
        public readonly array $metaWords
    )
    {
    }

    /**
     * @return array<int, string>
     */
    public function validate(DocumentDTO $documentDTO): array
    {
        $errors = [];

        foreach ($this->metaWords as $word) {
            if (array_key_exists($word, $documentDTO->metadata) === false) {
                $errors[] = sprintf('Required Metadata Field: %s', $word);
            }
        }

        return $errors;
    }
}