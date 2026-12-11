<?php
declare(strict_types=1);

namespace App\Services;

use App\DTO\DocumentDTO;
use App\Interfaces\ValidationInterface;
use App\Responses\ValidationResponse;

final class ExecutionService
{
    /**
     * @param array<int, ValidationInterface> $validators
     */
    public function __construct(
        public readonly array $validators
    )
    {
    }

    public function execute(DocumentDTO $documentDTO): ValidationResponse
    {
        $errors = [];
        foreach ($this->validators as $validator) {
            $errors = array_merge($errors, $validator->validate($documentDTO));
        }

        return new ValidationResponse($errors);
    }
}
