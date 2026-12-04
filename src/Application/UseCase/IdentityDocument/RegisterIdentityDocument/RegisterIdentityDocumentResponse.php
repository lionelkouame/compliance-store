<?php

declare(strict_types=1);

namespace App\Application\UseCase\IdentityDocument\RegisterIdentityDocument;

use App\Application\ReadModel\IdentityDocument\InfosIdentityDocument;

final readonly class RegisterIdentityDocumentResponse
{
    public function __construct(
        public InfosIdentityDocument $readModel,
    ) {}
}
