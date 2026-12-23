<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261223204944 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE editeur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_5A747EF6C6E55B5 (nom), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE exemplaire (id INT AUTO_INCREMENT NOT NULL, etat VARCHAR(255) NOT NULL, statut VARCHAR(255) NOT NULL, prix DOUBLE PRECISION NOT NULL, date_entree DATE NOT NULL, remarque LONGTEXT DEFAULT NULL, jeu_id INT NOT NULL, INDEX IDX_5EF83C928C9E392E (jeu_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE jeu (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, plateforme VARCHAR(255) NOT NULL, ean VARCHAR(13) NOT NULL, jaquette VARCHAR(255) NOT NULL, date_sortie DATE NOT NULL, resume LONGTEXT NOT NULL, duree_vie INT DEFAULT NULL, editeur_id INT NOT NULL, INDEX IDX_82E48DB53375BD21 (editeur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE jeu_studio (jeu_id INT NOT NULL, studio_id INT NOT NULL, INDEX IDX_F97F989B8C9E392E (jeu_id), INDEX IDX_F97F989B446F285F (studio_id), PRIMARY KEY (jeu_id, studio_id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE studio (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, date_fondation DATE NOT NULL, date_fermeture DATE DEFAULT NULL, pays VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_4A2B07B66C6E55B5 (nom), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE exemplaire ADD CONSTRAINT FK_5EF83C928C9E392E FOREIGN KEY (jeu_id) REFERENCES jeu (id)');
        $this->addSql('ALTER TABLE jeu ADD CONSTRAINT FK_82E48DB53375BD21 FOREIGN KEY (editeur_id) REFERENCES editeur (id)');
        $this->addSql('ALTER TABLE jeu_studio ADD CONSTRAINT FK_F97F989B8C9E392E FOREIGN KEY (jeu_id) REFERENCES jeu (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE jeu_studio ADD CONSTRAINT FK_F97F989B446F285F FOREIGN KEY (studio_id) REFERENCES studio (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE exemplaire DROP FOREIGN KEY FK_5EF83C928C9E392E');
        $this->addSql('ALTER TABLE jeu DROP FOREIGN KEY FK_82E48DB53375BD21');
        $this->addSql('ALTER TABLE jeu_studio DROP FOREIGN KEY FK_F97F989B8C9E392E');
        $this->addSql('ALTER TABLE jeu_studio DROP FOREIGN KEY FK_F97F989B446F285F');
        $this->addSql('DROP TABLE editeur');
        $this->addSql('DROP TABLE exemplaire');
        $this->addSql('DROP TABLE jeu');
        $this->addSql('DROP TABLE jeu_studio');
        $this->addSql('DROP TABLE studio');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
