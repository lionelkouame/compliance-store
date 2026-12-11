<?php

declare(strict_types=1);

namespace App\Application\ReadModel\System;

final readonly class SystemStatus
{
    public function __construct(
        public string $status,
        public string $version,
        public string $environment,
        public \DateTimeImmutable $timestamp,
    ) {}
}
