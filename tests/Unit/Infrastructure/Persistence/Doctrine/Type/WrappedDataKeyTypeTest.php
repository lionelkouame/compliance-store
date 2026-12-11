<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Document\WrappedDataKey;
use App\Infrastructure\Persistence\Doctrine\Type\Document\WrappedDataKeyType;
use Doctrine\DBAL\ParameterType;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use PHPUnit\Framework\TestCase;

/**
 * La clé de données chiffrée est binaire (BYTEA) : PostgreSQL la renvoie
 * sous forme de flux, que le type doit relire intégralement.
 */
final class WrappedDataKeyTypeTest extends TestCase
{
    public function testDeclaresABinaryColumnBoundAsBinary(): void
    {
        $type = new WrappedDataKeyType();

        self::assertSame('BYTEA', $type->getSQLDeclaration([], new PostgreSQLPlatform()));
        self::assertSame(ParameterType::BINARY, $type->getBindingType());
    }

    public function testRoundTripsBinaryBytes(): void
    {
        $type = new WrappedDataKeyType();
        $bytes = "\x00\xff".random_bytes(40);

        $stored = $type->convertToDatabaseValue(WrappedDataKey::make($bytes), new PostgreSQLPlatform());
        self::assertSame($bytes, $stored);

        self::assertSame($bytes, $type->convertToPHPValue($stored, new PostgreSQLPlatform())?->value());
    }

    public function testReadsAStreamReturnedByTheDriver(): void
    {
        $bytes = random_bytes(72);
        $stream = fopen('php://memory', 'r+b');
        self::assertIsResource($stream);
        fwrite($stream, $bytes);
        rewind($stream);

        $key = (new WrappedDataKeyType())->convertToPHPValue($stream, new PostgreSQLPlatform());

        self::assertSame($bytes, $key?->value());
    }

    public function testKeepsNull(): void
    {
        $type = new WrappedDataKeyType();

        self::assertNull($type->convertToPHPValue(null, new PostgreSQLPlatform()));
        self::assertNull($type->convertToDatabaseValue(null, new PostgreSQLPlatform()));
    }
}
