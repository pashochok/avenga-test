<?php
declare(strict_types = 1);

namespace App\Interfaces;

use App\DTO\DocumentDTO;

interface ValidationInterface
{
    /**
     * @return array<int, string>
     */
    public function validate(DocumentDTO $documentDTO): array;
}
