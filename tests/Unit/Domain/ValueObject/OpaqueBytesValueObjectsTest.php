<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Document\WrappedDataKey;
use App\Domain\ValueObject\Shared\Generic\EncryptedPayload;
use PHPUnit\Framework\TestCase;

/**
 * Octets chiffrés (contenu du document, clé de données enveloppée) : jamais
 * vides, restitués à l'identique.
 */
final class OpaqueBytesValueObjectsTest extends TestCase
{
    public function testWrappedDataKeyKeepsTheBytes(): void
    {
        $bytes = "\x00".random_bytes(40);

        $key = WrappedDataKey::make($bytes);

        self::assertSame($bytes, $key->value());
        self::assertSame($bytes, (string) $key);
    }

    public function testWrappedDataKeyRejectsAnEmptyKey(): void
    {
        $this->expectException(InvalidValueException::class);

        WrappedDataKey::make('');
    }

    public function testEncryptedPayloadKeepsTheBytes(): void
    {
        $bytes = random_bytes(64);

        self::assertSame($bytes, EncryptedPayload::make($bytes)->value());
    }

    public function testEncryptedPayloadRejectsAnEmptyCiphertext(): void
    {
        $this->expectException(InvalidValueException::class);

        EncryptedPayload::make('');
    }
}
