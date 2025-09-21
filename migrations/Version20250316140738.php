<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250316140738 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE etablissement ADD code_departement VARCHAR(255)');
        $this->addSql('ALTER TABLE etablissement ADD code_academie VARCHAR(255)');
        $this->addSql('ALTER TABLE etablissement ADD code_region VARCHAR(255)');
        $this->addSql('ALTER TABLE etablissement ADD code_commune VARCHAR(255)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE etablissement DROP code_departement');
        $this->addSql('ALTER TABLE etablissement DROP code_academie');
        $this->addSql('ALTER TABLE etablissement DROP code_region');
        $this->addSql('ALTER TABLE etablissement DROP code_commune');
    }
}
