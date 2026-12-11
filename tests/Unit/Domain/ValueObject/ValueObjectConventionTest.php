<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\ValueObject;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Garde-fou de la convention des value objects (issue #105) : chaque VO
 * (classe, hors enums, interfaces et traits) a un constructeur privé, se crée
 * via la factory statique make() et n'expose aucune propriété publique.
 */
final class ValueObjectConventionTest extends TestCase
{
    private const string NAMESPACE = 'App\\Domain\\ValueObject\\';

    /**
     * @return iterable<string, array{class-string}>
     */
    public static function valueObjects(): iterable
    {
        $root = \dirname(__DIR__, 4).'/src/Domain/ValueObject';
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if (!$file instanceof \SplFileInfo || 'php' !== $file->getExtension()) {
                continue;
            }

            $relative = substr($file->getPathname(), \strlen($root) + 1, -4);
            $class = self::NAMESPACE.str_replace('/', '\\', $relative);

            if (!class_exists($class)) {
                // Enums, interfaces et traits : pas de constructeur à contrôler.
                continue;
            }

            $reflection = new \ReflectionClass($class);

            if ($reflection->isEnum()) {
                continue;
            }

            yield $reflection->getShortName() => [$class];
        }
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('valueObjects')]
    public function testTheConstructorIsPrivate(string $class): void
    {
        $constructor = (new \ReflectionClass($class))->getConstructor();

        self::assertNotNull($constructor, \sprintf('%s doit déclarer un constructeur privé.', $class));
        self::assertTrue($constructor->isPrivate(), \sprintf('Le constructeur de %s doit être privé.', $class));
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('valueObjects')]
    public function testItIsCreatedThroughAStaticMakeFactory(string $class): void
    {
        $reflection = new \ReflectionClass($class);

        self::assertTrue($reflection->hasMethod('make'), \sprintf('%s doit exposer une factory make().', $class));

        $make = $reflection->getMethod('make');

        self::assertTrue($make->isPublic() && $make->isStatic(), \sprintf('%s::make() doit être publique et statique.', $class));
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('valueObjects')]
    public function testItExposesNoPublicProperty(string $class): void
    {
        $public = array_map(
            static fn (\ReflectionProperty $property): string => $property->getName(),
            (new \ReflectionClass($class))->getProperties(\ReflectionProperty::IS_PUBLIC),
        );

        self::assertSame([], $public, \sprintf('%s ne doit exposer que des accesseurs, pas de propriété publique.', $class));
    }
}
