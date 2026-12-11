<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\StorageSpace;

use App\Domain\Exception\InvalidValueException;

final readonly class StorageSpaceDescription
{
    /**
     * @throws InvalidValueException when the description is empty or too long
     */
    private function __construct(
        private string $value,
    ) {
        $trimmed = trim($this->value);

        if ('' === $trimmed) {
            throw new InvalidValueException('A storage space description cannot be empty.');
        }

        if (mb_strlen($trimmed) > 255) {
            throw new InvalidValueException('A storage space description cannot exceed 255 characters.');
        }
    }

    /**
     * @throws InvalidValueException when the description is empty or too long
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
