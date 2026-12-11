<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Storage\Flysystem;

use App\Domain\ValueObject\Shared\Identifier\DocumentId;
use App\Infrastructure\Storage\Flysystem\MiniIoStorage;
use League\Flysystem\Filesystem;
use League\Flysystem\FilesystemOperator;
use League\Flysystem\UnableToDeleteFile;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToWriteFile;
use League\Flysystem\Local\LocalFilesystemAdapter;
use PHPUnit\Framework\TestCase;

final class MiniIoStorageTest extends TestCase
{
    private const DOCUMENT_ID = '660e8400-e29b-41d4-a716-446655440000';

    private string $directory;
    private Filesystem $filesystem;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir().'/minio-gateway-test-'.bin2hex(random_bytes(6));
        $this->filesystem = new Filesystem(new LocalFilesystemAdapter($this->directory));
    }

    protected function tearDown(): void
    {
        $this->filesystem->deleteDirectory('/');
        @rmdir($this->directory);
    }

    public function testDeleteRemovesTheStoredContent(): void
    {
        $gateway = new MiniIoStorage($this->filesystem);
        $id = DocumentId::make(self::DOCUMENT_ID);

        $gateway->store($id, 'cipher-bytes');
        self::assertTrue($this->filesystem->fileExists('documents/'.self::DOCUMENT_ID));

        $gateway->delete($id);

        self::assertFalse($this->filesystem->fileExists('documents/'.self::DOCUMENT_ID));
    }

    public function testDeletingMissingContentIsNotAnError(): void
    {
        (new MiniIoStorage($this->filesystem))->delete(DocumentId::make(self::DOCUMENT_ID));

        self::assertFalse($this->filesystem->fileExists('documents/'.self::DOCUMENT_ID));
    }

    public function testStoreThenReadReturnsTheSameBytes(): void
    {
        $gateway = new MiniIoStorage($this->filesystem);
        $id = DocumentId::make(self::DOCUMENT_ID);

        $gateway->store($id, "\x00cipher-bytes\xff");

        self::assertSame("\x00cipher-bytes\xff", $gateway->read($id));
    }

    public function testAStorageFailureOnWriteIsTranslated(): void
    {
        $storage = $this->createStub(FilesystemOperator::class);
        $storage->method('write')->willThrowException(UnableToWriteFile::atLocation('documents/'.self::DOCUMENT_ID, 'bucket unreachable'));

        try {
            (new MiniIoStorage($storage))->store(DocumentId::make(self::DOCUMENT_ID), 'cipher-bytes');
            self::fail('A write failure must be reported.');
        } catch (\RuntimeException $exception) {
            self::assertStringContainsString('documents/'.self::DOCUMENT_ID, $exception->getMessage());
            self::assertInstanceOf(UnableToWriteFile::class, $exception->getPrevious());
        }
    }

    public function testAStorageFailureOnReadIsTranslated(): void
    {
        $storage = $this->createStub(FilesystemOperator::class);
        $storage->method('read')->willThrowException(UnableToReadFile::fromLocation('documents/'.self::DOCUMENT_ID));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unable to read the document');

        (new MiniIoStorage($storage))->read(DocumentId::make(self::DOCUMENT_ID));
    }

    public function testAStorageFailureOnDeleteIsTranslated(): void
    {
        $storage = $this->createStub(FilesystemOperator::class);
        $storage->method('delete')->willThrowException(UnableToDeleteFile::atLocation('documents/'.self::DOCUMENT_ID));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unable to delete the document');

        (new MiniIoStorage($storage))->delete(DocumentId::make(self::DOCUMENT_ID));
    }
}
