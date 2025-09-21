<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250316123524 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE etablissement ALTER nom DROP NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER departement DROP NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER region DROP NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER academie DROP NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER commune DROP NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE etablissement ALTER nom SET NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER departement SET NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER region SET NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER academie SET NOT NULL');
        $this->addSql('ALTER TABLE etablissement ALTER commune SET NOT NULL');
    }
}
