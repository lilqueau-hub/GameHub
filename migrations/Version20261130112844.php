<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261130112844 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE soiree_jeu ADD jeusoiree_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE soiree_jeu ADD CONSTRAINT FK_2E5D4F8DD4583D75 FOREIGN KEY (jeusoiree_id) REFERENCES jeu (id)');
        $this->addSql('CREATE INDEX IDX_2E5D4F8DD4583D75 ON soiree_jeu (jeusoiree_id)');
        $this->addSql('ALTER TABLE utilisateur ADD roles JSON NOT NULL, ADD est_confirme TINYINT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE soiree_jeu DROP FOREIGN KEY FK_2E5D4F8DD4583D75');
        $this->addSql('DROP INDEX IDX_2E5D4F8DD4583D75 ON soiree_jeu');
        $this->addSql('ALTER TABLE soiree_jeu DROP jeusoiree_id');
        $this->addSql('ALTER TABLE utilisateur DROP roles, DROP est_confirme');
    }
}
