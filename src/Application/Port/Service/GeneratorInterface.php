<?php

declare(strict_types=1);

namespace App\Application\Port\Service;

interface GeneratorInterface
{
    public function generate(): string;
}
