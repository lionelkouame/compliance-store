<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Service\IdValidatorInterface;
use App\Domain\ValueObject\Shared\Identifier\HolderId;
use App\Domain\ValueObject\Shared\Identifier\StorageSpaceId;
use PHPUnit\Framework\TestCase;

/**
 * Comportement commun des identifiants (IdentifierTrait) : validation
 * déléguée au port IdValidatorInterface, égalité par valeur.
 */
final class IdentifierTest extends TestCase
{
    private const UUID = '0193b9a4-1f7e-7c3a-9d2e-5a8b6c4d3e2f';

    public function testWithoutValidatorTheValueIsTrusted(): void
    {
        // Relecture depuis la persistance : la valeur a déjà été validée à l'écriture.
        self::assertSame('anything', HolderId::make('anything')->value());
    }

    public function testAcceptsAValueTheValidatorAccepts(): void
    {
        $id = HolderId::make(self::UUID, $this->validator(true));

        self::assertSame(self::UUID, (string) $id);
    }

    public function testRejectsAValueTheValidatorRefuses(): void
    {
        $this->expectException(InvalidValueException::class);
        $this->expectExceptionMessage('The ID "not-a-uuid" is not valid.');

        StorageSpaceId::make('not-a-uuid', $this->validator(false));
    }

    public function testEqualityIsByValue(): void
    {
        $id = HolderId::make(self::UUID);

        self::assertTrue($id->equals(HolderId::make(self::UUID)));
        self::assertFalse($id->equals(HolderId::make('0193b9a4-1f7e-7c3a-9d2e-000000000000')));
    }

    private function validator(bool $valid): IdValidatorInterface
    {
        return new readonly class($valid) implements IdValidatorInterface {
            public function __construct(private bool $valid) {}

            public function isValid(string $id): bool
            {
                return $this->valid;
            }
        };
    }
}
