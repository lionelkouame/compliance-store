<?php

declare(strict_types=1);

namespace App\Domain\ValueObject\Shared\Generic;

use App\Domain\ValueObject\Document\WrappedDataKey;

/**
 * Result of CipherGatewayInterface::encrypt(): the encrypted content plus
 * the wrapped Data Key needed to decrypt it back later.
 */
final readonly class EncryptionEnvelope
{
    private function __construct(
        private EncryptedPayload $payload,
        private WrappedDataKey $wrappedDataKey,
    ) {}

    public static function make(EncryptedPayload $payload, WrappedDataKey $wrappedDataKey): self
    {
        return new self($payload, $wrappedDataKey);
    }

    public function payload(): EncryptedPayload
    {
        return $this->payload;
    }

    public function wrappedDataKey(): WrappedDataKey
    {
        return $this->wrappedDataKey;
    }
}
