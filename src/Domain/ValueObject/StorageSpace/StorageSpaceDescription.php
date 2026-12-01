<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\StorageSpace;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\TextValueObjectTrait;

final readonly class StorageSpaceDescription
{
    /**
     * @throws InvalidValueException when the description is empty or too long
     */
    public function __construct(
        public string $value,
    ) {
        $trimmed = trim($this->value);

        if ('' === $trimmed) {
            throw new InvalidValueException('A storage space description cannot be empty.');
        }

        if (mb_strlen($trimmed) > 255) {
            throw new InvalidValueException('A storage space description cannot exceed 255 characters.');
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
}
