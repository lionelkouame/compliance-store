<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration unique décrivant l'intégralité du schéma (issue #102).
 *
 * Tant que la première version n'est pas livrée, le schéma vit dans ce seul
 * fichier : toute évolution du mapping s'ajoute ici (dans up() ET dans down())
 * au lieu de générer une nouvelle migration. Une base de dev existante se
 * recrée alors avec :
 *
 *   bin/console doctrine:database:drop --force
 *   bin/console doctrine:database:create
 *   bin/console doctrine:migrations:migrate --no-interaction
 *
 * À partir de la v1, ce fichier est figé et chaque évolution fait l'objet
 * d'une migration dédiée.
 */
final class Version20260803213327 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Schéma complet de compliance-store (migration unique jusqu\'à la v1).';
    }

    public function up(Schema $schema): void
    {
        // Personne physique.
        $this->addSql('CREATE TABLE natural_person (gender VARCHAR(20) NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, birth_date DATE NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id VARCHAR(36) NOT NULL, PRIMARY KEY (id))');

        // Titulaire : rattaché à une seule personne physique ; l'email est unique pour éviter les doublons en cas de créations concurrentes.
        $this->addSql('CREATE TABLE holder (natural_person_id VARCHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, birth_date DATE NOT NULL, status VARCHAR(20) NOT NULL, email VARCHAR(255) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, consent_collected_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, erasure_requested_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, anonymized_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, id VARCHAR(36) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D6A868BD3217BFAF ON holder (natural_person_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D6A868BDE7927C74 ON holder (email)');

        // Opérateur.
        $this->addSql('CREATE TABLE operator (natural_person_id VARCHAR(255) NOT NULL, label VARCHAR(255) NOT NULL, id VARCHAR(36) NOT NULL, PRIMARY KEY (id))');

        // Document chiffré (ADR 0002) : la clé de stockage est dérivée de l'id (ADR 0009), elle n'est pas persistée.
        $this->addSql('CREATE TABLE document (holder_id VARCHAR(36) NOT NULL, file_hash VARCHAR(64) NOT NULL, wrapped_data_key BYTEA NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, status_document VARCHAR(255) NOT NULL, id VARCHAR(36) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX idx_document_holder_id ON document (holder_id)');

        // Pièce d'identité : unique par (type, pays, numéro).
        $this->addSql('CREATE TABLE identity_document (type VARCHAR(20) NOT NULL, country VARCHAR(3) NOT NULL, number VARCHAR(20) NOT NULL, expires_at DATE NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id VARCHAR(36) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_identity_document_type_country_number ON identity_document (type, country, number)');

        // Espace de stockage.
        $this->addSql('CREATE TABLE storage_space (code VARCHAR(64) NOT NULL, name VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, status VARCHAR(20) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id VARCHAR(36) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_44A6081A77153098 ON storage_space (code)');
    }

    public function down(Schema $schema): void
    {
        // Ordre inverse de up() ; DROP TABLE supprime aussi les index associés.
        $this->addSql('DROP TABLE storage_space');
        $this->addSql('DROP TABLE identity_document');
        $this->addSql('DROP TABLE document');
        $this->addSql('DROP TABLE operator');
        $this->addSql('DROP TABLE holder');
        $this->addSql('DROP TABLE natural_person');
    }
}
