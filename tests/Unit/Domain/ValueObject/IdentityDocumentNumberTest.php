<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\IdentityDocument\IdentityDocumentNumber;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class IdentityDocumentNumberTest extends TestCase
{
    public function testAcceptsAValidNumber(): void
    {
        $number = IdentityDocumentNumber::make('18AB12345');

        self::assertSame('18AB12345', $number->value());
    }

    #[DataProvider('invalidNumberProvider')]
    public function testRejectsAnInvalidNumber(string $invalid): void
    {
        $this->expectException(InvalidValueException::class);
        IdentityDocumentNumber::make($invalid);
    }

    /**
     * @return iterable<string, array{0: string}>
     */
    public static function invalidNumberProvider(): iterable
    {
        yield 'empty' => [''];
        yield 'lowercase' => ['18ab12345'];
        yield 'separator' => ['18AB-12345'];
        yield 'too long' => [str_repeat('A', 21)];
    }

    public function testEqualsComparesValue(): void
    {
        self::assertTrue((IdentityDocumentNumber::make('18AB12345'))->equals(IdentityDocumentNumber::make('18AB12345')));
        self::assertFalse((IdentityDocumentNumber::make('18AB12345'))->equals(IdentityDocumentNumber::make('18AB12346')));
    }
}
