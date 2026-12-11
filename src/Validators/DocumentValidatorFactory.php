<?php
declare(strict_types=1);

namespace App\Validators;

use App\Enums\ValidatorNames;
use App\Interfaces\ValidationInterface;


final class DocumentValidatorFactory
{
    /**
     * @param array<string, mixed> $rules
     */
    public function __construct(
        public readonly array $rules
    )
    {
    }

    /**
     * @return array<int, ValidationInterface>
     */
    public function build(): array
    {
        $validators = [];
        foreach ($this->rules as $validator => $rule) {
            $validatorClass = ValidatorNames::tryFrom($validator) ?? throw new \InvalidArgumentException(
                    sprintf('Unknown validation rule "%s"', $validator)
                );
            $validators[] = new ($validatorClass->getValidator())($rule);
        }
        return $validators;
    }
}