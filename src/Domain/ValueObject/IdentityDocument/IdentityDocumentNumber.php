<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\IdentityDocument;

use App\Domain\Exception\InvalidValueException;

/**
 * Number printed on an identity document (e.g. "18AB12345"), unique for a
 * given document type and issuing country.
 */
final readonly class IdentityDocumentNumber
{
    /**
     * @throws InvalidValueException when the number is not 1 to 20 uppercase alphanumeric characters
     */
    private function __construct(
        private string $value,
    ) {
        if (1 !== preg_match('/^[A-Z0-9]{1,20}$/', $this->value)) {
            throw new InvalidValueException('An identity document number must be 1 to 20 uppercase alphanumeric characters.');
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
     * @throws InvalidValueException when the number is not 1 to 20 uppercase alphanumeric characters
     */
    public static function make(string $value): self
    {
        return new self($value);
    }
}
