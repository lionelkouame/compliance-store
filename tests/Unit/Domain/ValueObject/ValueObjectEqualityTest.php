<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\ValueObject\Document\Email;
use App\Domain\ValueObject\Document\FileHash;
use App\Domain\ValueObject\IdentityDocument\IdentityDocumentNumber;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Domain\ValueObject\Shared\Generic\CountryCode;
use App\Domain\ValueObject\StorageSpace\StorageSpaceCode;
use PHPUnit\Framework\TestCase;

/**
 * Égalité par valeur et représentation textuelle des value objects dont
 * les tests dédiés ne couvrent que la validation.
 */
final class ValueObjectEqualityTest extends TestCase
{
    public function testEmail(): void
    {
        $email = Email::make('jane.doe@example.com');

        self::assertTrue($email->equals(Email::make('jane.doe@example.com')));
        self::assertFalse($email->equals(Email::make('john.doe@example.com')));
    }

    public function testFileHash(): void
    {
        $hash = FileHash::make('content');

        self::assertSame(hash('sha256', 'content'), (string) $hash);
        self::assertTrue($hash->equals(FileHash::fromDigest(hash('sha256', 'content'))));
        self::assertFalse($hash->equals(FileHash::make('other content')));
    }

    public function testBirthDateComparesTheCalendarDayOnly(): void
    {
        $date = BirthDate::make('1990-01-15');

        self::assertTrue($date->equals(BirthDate::fromDateTime(new \DateTimeImmutable('1990-01-15 18:30'))));
        self::assertFalse($date->equals(BirthDate::make('1990-01-16')));
    }

    public function testCodesAndNumbersAreStringable(): void
    {
        self::assertSame('FRA', (string) CountryCode::make('FRA'));
        self::assertSame('EU-WEST-1', (string) StorageSpaceCode::make('EU-WEST-1'));
        self::assertSame('AB123456', (string) IdentityDocumentNumber::make('AB123456'));
    }
}
