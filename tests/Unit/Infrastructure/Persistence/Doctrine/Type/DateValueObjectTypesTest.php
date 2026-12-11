<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Persistence\Doctrine\Type;

use App\Domain\ValueObject\IdentityDocument\ExpiryDate;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Infrastructure\Persistence\Doctrine\Type\IdentityDocument\ExpiryDateType;
use App\Infrastructure\Persistence\Doctrine\Type\Shared\Generic\BirthDateType;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Types\Type;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Types Doctrine des dates calendaires (naissance, expiration) : colonne
 * SQL DATE, conversion depuis une chaîne ou un DateTimeImmutable, et erreurs
 * explicites sur une valeur inattendue plutôt qu'un objet incohérent.
 */
final class DateValueObjectTypesTest extends TestCase
{
    private PostgreSQLPlatform $platform;

    protected function setUp(): void
    {
        $this->platform = new PostgreSQLPlatform();
    }

    /**
     * @return iterable<string, array{Type, class-string}>
     */
    public static function types(): iterable
    {
        yield 'birth date' => [new BirthDateType(), BirthDate::class];
        yield 'expiry date' => [new ExpiryDateType(), ExpiryDate::class];
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('types')]
    public function testDeclaresADateColumn(Type $type, string $class): void
    {
        self::assertSame('DATE', $type->getSQLDeclaration([], $this->platform));
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('types')]
    public function testReadsADateString(Type $type, string $class): void
    {
        $value = $type->convertToPHPValue('1990-01-15', $this->platform);

        self::assertInstanceOf($class, $value);
        self::assertSame('1990-01-15', $type->convertToDatabaseValue($value, $this->platform));
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('types')]
    public function testReadsADateTimeImmutable(Type $type, string $class): void
    {
        $value = $type->convertToPHPValue(new \DateTimeImmutable('1990-01-15 13:45:00'), $this->platform);

        self::assertInstanceOf($class, $value);
        self::assertSame('1990-01-15', $type->convertToDatabaseValue($value, $this->platform));
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('types')]
    public function testKeepsNullAndAlreadyConvertedValues(Type $type, string $class): void
    {
        self::assertNull($type->convertToPHPValue(null, $this->platform));
        self::assertNull($type->convertToDatabaseValue(null, $this->platform));

        $value = $type->convertToPHPValue('1990-01-15', $this->platform);
        self::assertSame($value, $type->convertToPHPValue($value, $this->platform));
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('types')]
    public function testRejectsAnUnparsableDatabaseString(Type $type, string $class): void
    {
        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage('"not-a-date"');

        $type->convertToPHPValue('not-a-date', $this->platform);
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('types')]
    public function testRejectsADatabaseValueOfAnotherType(Type $type, string $class): void
    {
        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage('"int"');

        $type->convertToPHPValue(42, $this->platform);
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('types')]
    public function testRejectsAPhpValueOfAnotherType(Type $type, string $class): void
    {
        $this->expectException(\UnexpectedValueException::class);
        $this->expectExceptionMessage('"int"');

        $type->convertToDatabaseValue(42, $this->platform);
    }

    public function testBirthDateAcceptsARawDateOrStringForQueries(): void
    {
        $type = new BirthDateType();

        // Valeurs brutes utilisées comme paramètres de requête (findBy, DQL).
        self::assertSame('1990-01-15', $type->convertToDatabaseValue(new \DateTimeImmutable('1990-01-15 08:00'), $this->platform));
        self::assertSame('1990-01-15', $type->convertToDatabaseValue('1990-01-15', $this->platform));
    }
}
