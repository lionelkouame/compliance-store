<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared\Generic;

use App\Domain\Exception\InvalidValueException;

/**
 * ISO 3166-1 alpha-3 country code (e.g. "FRA"), as printed on identity
 * documents (ICAO 9303). Only the format is checked here: the Domain has no
 * dependency on a country registry.
 */
final readonly class CountryCode
{
    /**
     * @throws InvalidValueException when the code is not three uppercase letters
     */
    private function __construct(
        private string $value,
    ) {
        if (1 !== preg_match('/^[A-Z]{3}$/', $this->value)) {
            throw new InvalidValueException(\sprintf(
                'The country code "%s" must be an ISO 3166-1 alpha-3 code (3 uppercase letters).',
                $this->value,
            ));
        }
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function value(): string
    {
        return $this->value;
    }

    /**
     * @throws InvalidValueException when the code is not three uppercase letters
     */
    public static function make(string $value): self
    {
        return new self($value);
    }
}
