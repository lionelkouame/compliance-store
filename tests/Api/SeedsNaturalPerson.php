<?php

declare(strict_types=1);

namespace App\Tests\Api;

use App\Domain\Entity\NaturalPerson;
use App\Domain\Port\Repository\NaturalPersonRepositoryInterface;
use App\Domain\ValueObject\NaturalPerson\FirstName;
use App\Domain\ValueObject\NaturalPerson\Gender;
use App\Domain\ValueObject\NaturalPerson\LastName;
use App\Domain\ValueObject\Shared\Generic\BirthDate;
use App\Domain\ValueObject\Shared\Identifier\NaturalPersonId;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Un titulaire est toujours rattaché à une personne physique existante :
 * les tests qui créent un titulaire commencent par enregistrer celle-ci,
 * avec un identifiant connu d'avance.
 */
trait SeedsNaturalPerson
{
    private const string NATURAL_PERSON_ID = '0192f0c1-0000-7000-8000-0000000000aa';

    private function seedNaturalPerson(): void
    {
        $container = self::getContainer();

        $container->get(EntityManagerInterface::class)
            ->createQuery('DELETE FROM '.NaturalPerson::class)
            ->execute();

        $container->get(NaturalPersonRepositoryInterface::class)->add(NaturalPerson::create(
            NaturalPersonId::make(self::NATURAL_PERSON_ID),
            Gender::Female,
            FirstName::make('Jane'),
            LastName::make('Doe'),
            BirthDate::make('1990-01-01'),
        ));
    }
}
