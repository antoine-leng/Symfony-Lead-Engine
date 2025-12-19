<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251220000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add lead_purchase table and credits field to professional for marketplace system';
    }

    public function up(Schema $schema): void
    {
        // Ajouter le champ credits dans professional (par défaut 100 crédits)
        $this->addSql('ALTER TABLE professional ADD credits INT NOT NULL DEFAULT 100');

        // Créer la table lead_purchase
        $this->addSql('CREATE TABLE lead_purchase (
            id INT AUTO_INCREMENT NOT NULL,
            professional_id INT NOT NULL,
            quote_request_id INT NOT NULL,
            credits_cost INT NOT NULL,
            purchased_at DATETIME NOT NULL,
            INDEX IDX_LEAD_PURCHASE_PRO (professional_id),
            INDEX IDX_LEAD_PURCHASE_QUOTE (quote_request_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');

        // Ajouter les contraintes de clés étrangères
        $this->addSql('ALTER TABLE lead_purchase ADD CONSTRAINT FK_LEAD_PURCHASE_PRO FOREIGN KEY (professional_id) REFERENCES professional (id)');
        $this->addSql('ALTER TABLE lead_purchase ADD CONSTRAINT FK_LEAD_PURCHASE_QUOTE FOREIGN KEY (quote_request_id) REFERENCES quote_request (id)');

        // Supprimer la colonne assigned_professional_id de quote_request (plus utilisée dans le système marketplace)
        $this->addSql('ALTER TABLE quote_request DROP FOREIGN KEY FK_D478271B2FB36A3D');
        $this->addSql('DROP INDEX IDX_D478271B2FB36A3D ON quote_request');
        $this->addSql('ALTER TABLE quote_request DROP assigned_professional_id');

        // Mettre à jour tous les leads existants pour qu'ils soient "available"
        $this->addSql('UPDATE quote_request SET status = "available" WHERE status = "pending" OR status = "assigned"');
    }

    public function down(Schema $schema): void
    {
        // Supprimer la table lead_purchase
        $this->addSql('ALTER TABLE lead_purchase DROP FOREIGN KEY FK_LEAD_PURCHASE_PRO');
        $this->addSql('ALTER TABLE lead_purchase DROP FOREIGN KEY FK_LEAD_PURCHASE_QUOTE');
        $this->addSql('DROP TABLE lead_purchase');

        // Supprimer le champ credits
        $this->addSql('ALTER TABLE professional DROP credits');

        // Remettre la colonne assigned_professional_id
        $this->addSql('ALTER TABLE quote_request ADD assigned_professional_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE quote_request ADD CONSTRAINT FK_D478271B2FB36A3D FOREIGN KEY (assigned_professional_id) REFERENCES professional (id)');
        $this->addSql('CREATE INDEX IDX_D478271B2FB36A3D ON quote_request (assigned_professional_id)');
    }
}
