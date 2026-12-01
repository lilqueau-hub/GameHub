<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201131309 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reservation ADD soiree_reservation_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C849554FF46727 FOREIGN KEY (soiree_reservation_id) REFERENCES soiree_jeu (id)');
        $this->addSql('CREATE INDEX IDX_42C849554FF46727 ON reservation (soiree_reservation_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C849554FF46727');
        $this->addSql('DROP INDEX IDX_42C849554FF46727 ON reservation');
        $this->addSql('ALTER TABLE reservation DROP soiree_reservation_id');
    }
}
