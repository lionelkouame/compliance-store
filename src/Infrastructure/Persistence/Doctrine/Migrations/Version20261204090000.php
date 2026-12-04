<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Rattache chaque titulaire à une personne physique.
 *
 * L'index unique garantit qu'une personne physique n'a qu'un seul titulaire,
 * y compris quand deux créations concurrentes passent le contrôle du use case.
 *
 * Échoue si la table holder contient déjà des lignes : elles n'ont pas de
 * personne physique à laquelle se rattacher et doivent être traitées avant.
 */
final class Version20261204090000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Link holder to natural_person through a unique natural_person_id';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE holder ADD natural_person_id VARCHAR(36) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_HOLDER_NATURAL_PERSON ON holder (natural_person_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_HOLDER_NATURAL_PERSON');
        $this->addSql('ALTER TABLE holder DROP natural_person_id');
    }
}
