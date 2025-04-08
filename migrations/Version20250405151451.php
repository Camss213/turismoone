<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250405151451 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur ADD adresse VARCHAR(255) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur ADD code_postal VARCHAR(10) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur ADD ville VARCHAR(100) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur ADD pays VARCHAR(100) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur ADD telephone_fixe VARCHAR(20) DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur ADD sexe VARCHAR(10) DEFAULT NULL
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE SCHEMA public
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur DROP adresse
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur DROP code_postal
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur DROP ville
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur DROP pays
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur DROP telephone_fixe
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE utilisateur DROP sexe
        SQL);
    }
}
