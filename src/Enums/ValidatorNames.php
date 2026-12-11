<?php
declare(strict_types=1);

namespace App\Enums;

use App\Interfaces\ValidationInterface;
use App\Validators\DocumentSizeValidator;
use App\Validators\MetaDataValidator;
use App\Validators\ProhibitedWordValidator;

enum ValidatorNames: string
{
    case DocumentSize = 'DocumentSize';
    case MetaData = 'MetaData';
    case ProhibitedWord = 'ProhibitedWord';

    /** @return class-string<ValidationInterface> */
    public function getValidator(): string
    {
        return match ($this) {
            self::DocumentSize => DocumentSizeValidator::class,
            self::MetaData => MetaDataValidator::class,
            self::ProhibitedWord => ProhibitedWordValidator::class,
        };
    }
}