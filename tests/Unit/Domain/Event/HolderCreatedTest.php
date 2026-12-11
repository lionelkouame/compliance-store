<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\Event;

use App\Domain\Entity\Holder;
use App\Domain\Event\Holder\HolderCreated;
use App\Domain\ValueObject\Document\Email;
use App\Domain\ValueObject\Holder\HolderName;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Domain\ValueObject\Shared\Identifier\HolderId;
use App\Domain\ValueObject\Shared\Identifier\NaturalPersonId;
use PHPUnit\Framework\TestCase;

final class HolderCreatedTest extends TestCase
{
    public function testIsBuiltFromTheHolder(): void
    {
        $holder = Holder::create(
            HolderId::make('0193b9a4-1f7e-7c3a-9d2e-5a8b6c4d3e2f'),
            NaturalPersonId::make('0193b9a4-1f7e-7c3a-9d2e-000000000001'),
            HolderName::make('Jane Doe'),
            BirthDate::make('1990-01-15'),
            Email::make('jane.doe@example.com'),
        );

        $event = HolderCreated::fromHolder($holder);

        self::assertTrue($event->holderId()->equals($holder->id()));
        self::assertTrue($event->naturalPersonId()->equals($holder->naturalPersonId()));
        self::assertTrue($event->email()->equals($holder->email()));
        self::assertEquals($holder->createdAt(), $event->occurredAt());
    }
}
