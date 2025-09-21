<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250323101947 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE commentaire ALTER date_creation TYPE TIMESTAMP(0) WITHOUT TIME ZONE');
        $this->addSql('ALTER TABLE etablissement ADD coord_x DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE etablissement ADD coord_y DOUBLE PRECISION DEFAULT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER code_departement SET NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER code_academie SET NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER code_region SET NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER code_commune SET NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE commentaire ALTER date_creation TYPE DATE');
        $this->addSql('ALTER TABLE etablissement DROP coord_x');
        $this->addSql('ALTER TABLE etablissement DROP coord_y');
        $this->addSql('ALTER TABLE etablissement ALTER code_departement DROP NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER code_academie DROP NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER code_region DROP NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER code_commune DROP NOT NULL');
    }
}
