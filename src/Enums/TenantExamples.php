<?php
declare(strict_types=1);

namespace App\Enums;

enum TenantExamples: int
{
    case TENANT_1 = 1;
    case TENANT_2 = 2;
    case TENANT_3 = 3;
    case TENANT_4 = 4;
    case TENANT_5 = 5;

    /**
     * @return array<string, mixed>
     */
    public function getDemoData(): array
    {
        return match ($this) {
            self::TENANT_1 => [
                'DocumentSize' => 500,
                'MetaData' => ['keyword', 'type'],
                'ProhibitedWord' => ['spam', 'fraud']
            ],
            self::TENANT_2 => [
                'DocumentSize' => 1500,
                'ProhibitedWord' => ['spam']
            ],
            self::TENANT_3 => [
                'MetaData' => ['keyword'],
            ],
            self::TENANT_4 => [
                'MetaDataWrong' => ['keyword'],
            ],
            self::TENANT_5 => [
                'ProhibitedWord' => ['spam'],
                'DocSize' => 500,
            ],
        };
    }
}