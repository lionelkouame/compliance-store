<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use App\Domain\Exception\InvalidValueException;
use App\Domain\ValueObject\Holder\HolderName;
use App\Domain\ValueObject\NaturalPerson\FirstName;
use App\Domain\ValueObject\NaturalPerson\LastName;
use App\Domain\ValueObject\StorageSpace\StorageSpaceDescription;
use App\Domain\ValueObject\StorageSpace\StorageSpaceName;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Textes libres bornés (noms, description) : non vides une fois les espaces
 * retirés, 255 caractères au plus, égalité par valeur.
 */
final class BoundedTextValueObjectsTest extends TestCase
{
    /**
     * @return iterable<string, array{\Closure(string): (object&\Stringable)}>
     */
    public static function factories(): iterable
    {
        yield 'holder name' => [static fn (string $value): HolderName => HolderName::make($value)];
        yield 'first name' => [static fn (string $value): FirstName => FirstName::make($value)];
        yield 'last name' => [static fn (string $value): LastName => LastName::make($value)];
        yield 'storage space name' => [static fn (string $value): StorageSpaceName => StorageSpaceName::make($value)];
        yield 'storage space description' => [static fn (string $value): StorageSpaceDescription => StorageSpaceDescription::make($value)];
    }

    /**
     * @param \Closure(string): (object&\Stringable) $make
     */
    #[DataProvider('factories')]
    public function testAcceptsUpTo255Characters(\Closure $make): void
    {
        $value = str_repeat('é', 255);

        self::assertSame($value, (string) $make($value));
    }

    /**
     * @param \Closure(string): (object&\Stringable) $make
     */
    #[DataProvider('factories')]
    public function testRejectsABlankValue(\Closure $make): void
    {
        $this->expectException(InvalidValueException::class);
        $this->expectExceptionMessage('cannot be empty');

        $make(" \t ");
    }

    /**
     * @param \Closure(string): (object&\Stringable) $make
     */
    #[DataProvider('factories')]
    public function testRejectsMoreThan255Characters(\Closure $make): void
    {
        $this->expectException(InvalidValueException::class);
        $this->expectExceptionMessage('cannot exceed 255 characters');

        $make(str_repeat('a', 256));
    }

    /**
     * @param \Closure(string): (HolderName|FirstName|LastName|StorageSpaceName|StorageSpaceDescription) $make
     */
    #[DataProvider('factories')]
    public function testEqualityIsByValue(\Closure $make): void
    {
        $value = $make('Jane');

        self::assertTrue($value->equals($make('Jane')));
        self::assertFalse($value->equals($make('John')));
        self::assertSame('Jane', $value->value());
    }
}
