<?php
declare(strict_types=1);

namespace App\Validators;

use App\DTO\DocumentDTO;
use App\Interfaces\ValidationInterface;

final class ProhibitedWordValidator implements ValidationInterface
{
    /**
     * @param array<string> $prohibitedWords
     */
    public function __construct(
        public readonly array $prohibitedWords
    )
    {
        foreach ($prohibitedWords as $word) {
            if (trim($word) === '') {
                throw new \InvalidArgumentException('Word must not be empty');
            }
        }
    }

    /**
     * @return array<int, string>
     */
    public function validate(DocumentDTO $documentDTO): array
    {
        $errors = [];

        foreach ($this->prohibitedWords as $word) {
            if (stripos($documentDTO->content, $word) !== false) {
                $errors[] = sprintf('Text Contains Prohibited Word: %s', $word);
            }
        }

        return $errors;
    }
}