<?php
declare(strict_types=1);

namespace App\Responses;

final class ValidationResponse
{
    /**
     * @param array<int, string> $errors
     */
    public function __construct(
        public readonly array $errors
    ){
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }
}
