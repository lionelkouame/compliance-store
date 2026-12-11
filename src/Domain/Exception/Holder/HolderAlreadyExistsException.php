<?php

declare(strict_types=1);

namespace App\Domain\Exception\Holder;

use App\Domain\Exception\AlreadyExistException;

class HolderAlreadyExistsException extends AlreadyExistException
{
    public function __construct(string $message = 'A holder with this email already exists.')
    {
        parent::__construct($message);
    }

    /**
     * Une personne physique ne peut être rattachée qu'à un seul titulaire.
     */
    public static function forNaturalPerson(): self
    {
        return new self('A holder already exists for this natural person.');
    }
}
