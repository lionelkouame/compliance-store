<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\StorageSpace;

use App\Domain\Exception\InvalidValueException;

/**
 * Human-readable, unique code identifying a storage space (e.g. "EU-WEST-1").
 */
final readonly class StorageSpaceCode
{
    /**
     * @throws InvalidValueException when the code does not match the allowed format
     */
    private function __construct(
        private string $value,
    ) {
        if (1 !== preg_match('/^[A-Z0-9](?:[A-Z0-9_-]{0,62}[A-Z0-9])?$/', $this->value)) {
            throw new InvalidValueException(\sprintf(
                'The storage space code "%s" must be 1 to 64 uppercase alphanumeric characters, dashes or underscores, and cannot start or end with a separator.',
                $this->value,
            ));
        }
    }

    /**
     * @throws InvalidValueException when the code does not match the allowed format
     */
    public static function make(string $value): self
    {
        return new self($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
