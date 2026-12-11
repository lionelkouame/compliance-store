<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\StorageSpace\StorageSpaceCode;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class StorageSpaceCodeTest extends TestCase
{
    public function testAcceptsAValidCode(): void
    {
        $code = StorageSpaceCode::make('EU-WEST_1');

        self::assertSame('EU-WEST_1', $code->value());
    }

    #[DataProvider('invalidCodeProvider')]
    public function testRejectsAnInvalidCode(string $invalid): void
    {
        $this->expectException(InvalidValueException::class);
        StorageSpaceCode::make($invalid);
    }

    /**
     * @return iterable<string, array{0: string}>
     */
    public static function invalidCodeProvider(): iterable
    {
        yield 'empty' => [''];
        yield 'lowercase' => ['eu-west-1'];
        yield 'leading separator' => ['-EU-WEST-1'];
        yield 'trailing separator' => ['EU-WEST-1-'];
        yield 'invalid character' => ['EU WEST 1'];
    }

    public function testEqualsComparesValue(): void
    {
        self::assertTrue((StorageSpaceCode::make('EU-WEST-1'))->equals(StorageSpaceCode::make('EU-WEST-1')));
        self::assertFalse((StorageSpaceCode::make('EU-WEST-1'))->equals(StorageSpaceCode::make('EU-WEST-2')));
    }
}
