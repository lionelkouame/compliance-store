<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Type\StorageSpace;

use App\Domain\ValueObject\StorageSpace\StorageSpaceName;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

final class StorageSpaceNameType extends StringType
{
    public const NAME = 'storage_space_name';

    public function convertToPHPValue(mixed $value, AbstractPlatform $platform): ?StorageSpaceName
    {
        return \is_string($value) ? StorageSpaceName::make($value) : null;
    }

    public function convertToDatabaseValue(mixed $value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        return $value instanceof StorageSpaceName ? $value->value() : (\is_string($value) ? $value : null);
    }
}
