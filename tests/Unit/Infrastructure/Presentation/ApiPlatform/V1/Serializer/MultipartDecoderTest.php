<?php

declare(strict_types=1);

namespace App\Tests\Unit\Infrastructure\Presentation\ApiPlatform\V1\Serializer;

use App\Infrastructure\Presentation\ApiPlatform\V1\Serializer\MultipartDecoder;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;

final class MultipartDecoderTest extends TestCase
{
    public function testSupportsOnlyTheMultipartFormat(): void
    {
        $decoder = new MultipartDecoder(new RequestStack());

        self::assertTrue($decoder->supportsDecoding('multipart'));
        self::assertFalse($decoder->supportsDecoding('json'));
    }

    public function testDecodesFormFieldsAndFiles(): void
    {
        $file = new UploadedFile(__FILE__, 'passport.pdf', 'application/pdf', test: true);
        $requestStack = new RequestStack();
        $requestStack->push(new Request(
            request: ['holderId' => 'abc', 'tags' => '["kyc","eu"]'],
            files: ['file' => $file],
        ));

        $data = (new MultipartDecoder($requestStack))->decode('', 'multipart');

        // Un champ JSON valide est décodé ; une simple chaîne est conservée telle quelle.
        self::assertSame(['holderId' => 'abc', 'tags' => ['kyc', 'eu'], 'file' => $file], $data);
    }

    public function testReturnsNullOutsideOfARequest(): void
    {
        self::assertNull((new MultipartDecoder(new RequestStack()))->decode('', 'multipart'));
    }
}
