<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Shared\Generic\CountryCode;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CountryCodeTest extends TestCase
{
    public function testAcceptsAValidCode(): void
    {
        $code = CountryCode::make('FRA');

        self::assertSame('FRA', $code->value());
    }

    #[DataProvider('invalidCodeProvider')]
    public function testRejectsAnInvalidCode(string $invalid): void
    {
        $this->expectException(InvalidValueException::class);
        CountryCode::make($invalid);
    }

    /**
     * @return iterable<string, array{0: string}>
     */
    public static function invalidCodeProvider(): iterable
    {
        yield 'empty' => [''];
        yield 'alpha-2' => ['FR'];
        yield 'too long' => ['FRAN'];
        yield 'lowercase' => ['fra'];
        yield 'digits' => ['250'];
    }

    public function testEqualsComparesValue(): void
    {
        self::assertTrue((CountryCode::make('FRA'))->equals(CountryCode::make('FRA')));
        self::assertFalse((CountryCode::make('FRA'))->equals(CountryCode::make('DEU')));
    }
}
