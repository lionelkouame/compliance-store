<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type\StorageSpace;

use App\Domain\ValueObject\StorageSpace\StorageSpaceDescription;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

final class StorageSpaceDescriptionType extends StringType
{
    public const NAME = 'storage_space_description';

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?StorageSpaceDescription
    {
        return \is_string($value) ? StorageSpaceDescription::make($value) : null;
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        return $value instanceof StorageSpaceDescription ? $value->value() : (\is_string($value) ? $value : null);
    }
}
