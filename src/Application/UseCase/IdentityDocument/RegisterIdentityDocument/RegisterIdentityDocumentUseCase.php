<?php

declare(strict_types=1);

namespace App\Application\UseCase\IdentityDocument\RegisterIdentityDocument;

use App\Application\Port\Service\GeneratorInterface;
use App\Domain\Entity\IdentityDocument;
use App\Domain\Exception\IdentityDocument\IdentityDocumentAlreadyExistsException;
use App\Domain\Exception\IdentityDocument\IdentityDocumentExpiredException;
use App\Domain\Exception\InvalidValueException;
use App\Domain\Port\Repository\IdentityDocumentRepositoryInterface;
use App\Application\ReadModel\IdentityDocument\InfosIdentityDocument;
use App\Domain\ValueObject\Document\IdentityDocumentType;
use App\Domain\ValueObject\IdentityDocument\ExpiryDate;
use App\Domain\ValueObject\IdentityDocument\IdentityDocumentNumber;
use App\Domain\ValueObject\Shared\Generic\CountryCode;
use App\Domain\ValueObject\Shared\Identifier\IdentityDocumentId;

final readonly class RegisterIdentityDocumentUseCase
{
    public function __construct(
        private IdentityDocumentRepositoryInterface $identityDocuments,
        private GeneratorInterface $idGenerator,
    ) {}

    /**
     * @throws IdentityDocumentAlreadyExistsException when the document is already registered
     * @throws IdentityDocumentExpiredException when the document has already expired
     * @throws InvalidValueException when a field breaks a value object invariant
     */
    public function execute(RegisterIdentityDocumentRequest $request): RegisterIdentityDocumentResponse
    {
        $type = IdentityDocumentType::fromString($request->type);
        $country = CountryCode::make($request->country);
        $number = IdentityDocumentNumber::make($request->number);

        if (null !== $this->identityDocuments->findByNumber($type, $country, $number)) {
            throw IdentityDocumentAlreadyExistsException::withType($type, $country);
        }

        $identityDocument = IdentityDocument::create(
            id: IdentityDocumentId::make($this->idGenerator->generate()),
            type: $type,
            country: $country,
            number: $number,
            expiresAt: ExpiryDate::make($request->expiresAt),
        );

        $this->identityDocuments->add($identityDocument);

        return new RegisterIdentityDocumentResponse(InfosIdentityDocument::fromEntity($identityDocument));
    }
}
