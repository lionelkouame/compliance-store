<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\Document\Email;
use App\Domain\ValueObject\Document\FileHash;
use App\Domain\ValueObject\Holder\HolderName;
use App\Domain\ValueObject\IdentityDocument\IdentityDocumentNumber;
use App\Domain\ValueObject\NaturalPerson\FirstName;
use App\Domain\ValueObject\NaturalPerson\LastName;
use App\Domain\ValueObject\Shared\Generic\CountryCode;
use App\Domain\ValueObject\Shared\Identifier\DocumentId;
use App\Domain\ValueObject\Shared\Identifier\HolderId;
use App\Domain\ValueObject\Shared\Identifier\IdentityDocumentId;
use App\Domain\ValueObject\Shared\Identifier\NaturalPersonId;
use App\Domain\ValueObject\Shared\Identifier\StorageSpaceId;
use App\Domain\ValueObject\StorageSpace\StorageSpaceCode;
use App\Domain\ValueObject\StorageSpace\StorageSpaceDescription;
use App\Domain\ValueObject\StorageSpace\StorageSpaceName;
use App\Infrastructure\Persistence\Doctrine\Type\Document\EmailType;
use App\Infrastructure\Persistence\Doctrine\Type\Document\FileHashType;
use App\Infrastructure\Persistence\Doctrine\Type\Holder\HolderNameType;
use App\Infrastructure\Persistence\Doctrine\Type\IdentityDocument\IdentityDocumentNumberType;
use App\Infrastructure\Persistence\Doctrine\Type\NaturalPerson\FirstNameType;
use App\Infrastructure\Persistence\Doctrine\Type\NaturalPerson\LastNameType;
use App\Infrastructure\Persistence\Doctrine\Type\Shared\Generic\CountryCodeType;
use App\Infrastructure\Persistence\Doctrine\Type\Shared\Identifier\DocumentIdType;
use App\Infrastructure\Persistence\Doctrine\Type\Shared\Identifier\HolderIdType;
use App\Infrastructure\Persistence\Doctrine\Type\Shared\Identifier\IdentityDocumentIdType;
use App\Infrastructure\Persistence\Doctrine\Type\Shared\Identifier\NaturalPersonIdType;
use App\Infrastructure\Persistence\Doctrine\Type\Shared\Identifier\StorageSpaceIdType;
use App\Infrastructure\Persistence\Doctrine\Type\StorageSpace\StorageSpaceCodeType;
use App\Infrastructure\Persistence\Doctrine\Type\StorageSpace\StorageSpaceDescriptionType;
use App\Infrastructure\Persistence\Doctrine\Type\StorageSpace\StorageSpaceNameType;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Types\Type;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Types Doctrine qui stockent un value object sous forme de chaîne :
 * l'aller-retour PHP ↔ base doit restituer la même valeur, et NULL doit
 * rester NULL pour les colonnes qui l'admettent.
 */
final class StringValueObjectTypesTest extends TestCase
{
    private const UUID = '0193b9a4-1f7e-7c3a-9d2e-5a8b6c4d3e2f';
    private const DIGEST = 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855';

    /**
     * @return iterable<string, array{Type, object&\Stringable, string}>
     */
    public static function types(): iterable
    {
        yield 'email' => [new EmailType(), Email::make('jane.doe@example.com'), 'jane.doe@example.com'];
        yield 'file hash' => [new FileHashType(), FileHash::fromDigest(self::DIGEST), self::DIGEST];
        yield 'holder name' => [new HolderNameType(), HolderName::make('Jane Doe'), 'Jane Doe'];
        yield 'identity document number' => [new IdentityDocumentNumberType(), IdentityDocumentNumber::make('AB123456'), 'AB123456'];
        yield 'first name' => [new FirstNameType(), FirstName::make('Jane'), 'Jane'];
        yield 'last name' => [new LastNameType(), LastName::make('Doe'), 'Doe'];
        yield 'country code' => [new CountryCodeType(), CountryCode::make('FRA'), 'FRA'];
        yield 'storage space code' => [new StorageSpaceCodeType(), StorageSpaceCode::make('EU-WEST-1'), 'EU-WEST-1'];
        yield 'storage space name' => [new StorageSpaceNameType(), StorageSpaceName::make('EU West Primary'), 'EU West Primary'];
        yield 'storage space description' => [new StorageSpaceDescriptionType(), StorageSpaceDescription::make('Primary storage'), 'Primary storage'];
        yield 'document id' => [new DocumentIdType(), DocumentId::make(self::UUID), self::UUID];
        yield 'holder id' => [new HolderIdType(), HolderId::make(self::UUID), self::UUID];
        yield 'identity document id' => [new IdentityDocumentIdType(), IdentityDocumentId::make(self::UUID), self::UUID];
        yield 'natural person id' => [new NaturalPersonIdType(), NaturalPersonId::make(self::UUID), self::UUID];
        yield 'storage space id' => [new StorageSpaceIdType(), StorageSpaceId::make(self::UUID), self::UUID];
    }

    /**
     * @return iterable<string, array{Type}>
     */
    public static function allTypes(): iterable
    {
        foreach (self::types() as $name => [$type]) {
            yield $name => [$type];
        }
    }

    /**
     * Types dont la colonne peut valoir NULL (les identifiants obligatoires
     * refusent NULL côté PHP, voir testMandatoryIdentifierTypesRejectARawValue).
     *
     * @return iterable<string, array{Type}>
     */
    public static function nullableTypes(): iterable
    {
        foreach (self::types() as $name => [$type]) {
            if (!$type instanceof DocumentIdType && !$type instanceof HolderIdType && !$type instanceof NaturalPersonIdType) {
                yield $name => [$type];
            }
        }
    }

    #[DataProvider('types')]
    public function testRoundTripsTheValueObject(Type $type, \Stringable $valueObject, string $databaseValue): void
    {
        $platform = new PostgreSQLPlatform();

        self::assertSame($databaseValue, $type->convertToDatabaseValue($valueObject, $platform));

        $restored = $type->convertToPHPValue($databaseValue, $platform);
        self::assertInstanceOf($valueObject::class, $restored);
        self::assertSame((string) $valueObject, (string) $restored);
    }

    #[DataProvider('allTypes')]
    public function testANullDatabaseValueGivesNull(Type $type): void
    {
        self::assertNull($type->convertToPHPValue(null, new PostgreSQLPlatform()));
    }

    #[DataProvider('nullableTypes')]
    public function testANullPhpValueIsStoredAsNull(Type $type): void
    {
        self::assertNull($type->convertToDatabaseValue(null, new PostgreSQLPlatform()));
    }

    public function testMandatoryIdentifierTypesRejectARawValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        (new HolderIdType())->convertToDatabaseValue(null, new PostgreSQLPlatform());
    }
}
