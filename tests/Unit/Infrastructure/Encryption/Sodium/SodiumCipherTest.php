<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Encryption\Sodium;

use App\Domain\ValueObject\Shared\Generic\EncryptedPayload;
use App\Infrastructure\Encryption\Sodium\SodiumCipher;
use PHPUnit\Framework\TestCase;

final class SodiumCipherTest extends TestCase
{
    public function testEncryptThenDecryptRoundTripsThePlaintext(): void
    {
        $gateway = new SodiumCipher(random_bytes(\SODIUM_CRYPTO_SECRETBOX_KEYBYTES));

        $envelope = $gateway->encrypt('sensitive document content');

        self::assertNotSame('sensitive document content', $envelope->payload()->value());

        $plaintext = $gateway->decrypt($envelope->payload(), $envelope->wrappedDataKey());

        self::assertSame('sensitive document content', $plaintext);
    }

    public function testDecryptFailsWithAWrongMasterKey(): void
    {
        $envelope = (new SodiumCipher(random_bytes(\SODIUM_CRYPTO_SECRETBOX_KEYBYTES)))->encrypt('secret');

        $otherGateway = new SodiumCipher(random_bytes(\SODIUM_CRYPTO_SECRETBOX_KEYBYTES));

        $this->expectException(\RuntimeException::class);
        $otherGateway->decrypt($envelope->payload(), $envelope->wrappedDataKey());
    }

    public function testConstructorRejectsAMasterKeyWithTheWrongLength(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new SodiumCipher('too-short');
    }

    public function testDecryptFailsWhenTheStoredContentWasTamperedWith(): void
    {
        $gateway = new SodiumCipher(random_bytes(\SODIUM_CRYPTO_SECRETBOX_KEYBYTES));
        $envelope = $gateway->encrypt('secret');

        // Un seul octet modifié après le nonce : le MAC Poly1305 doit le détecter.
        $bytes = $envelope->payload()->value();
        $position = \SODIUM_CRYPTO_SECRETBOX_NONCEBYTES + 1;
        $bytes[$position] = \chr(\ord($bytes[$position]) ^ 0x01);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unable to decrypt the document');

        $gateway->decrypt(EncryptedPayload::make($bytes), $envelope->wrappedDataKey());
    }
}
