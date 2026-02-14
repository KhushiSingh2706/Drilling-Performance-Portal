<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250701071843 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SEQUENCE block_meta_detail_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE block_meta_detail (id INT NOT NULL, block VARCHAR(255) NOT NULL, coal_field VARCHAR(255) NOT NULL, state VARCHAR(255) NOT NULL, district1 VARCHAR(255) NOT NULL, district2 VARCHAR(255) NOT NULL, area VARCHAR(255) NOT NULL, type_of_block VARCHAR(255) NOT NULL, executed_through VARCHAR(255) NOT NULL, agency VARCHAR(255) NOT NULL, fund_type VARCHAR(255) NOT NULL, envisaged_meterage DOUBLE PRECISION NOT NULL, drilled_upto_march2024 DOUBLE PRECISION NOT NULL, proposed_drilling_fy2024 DOUBLE PRECISION NOT NULL, PRIMARY KEY(id))');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP SEQUENCE block_meta_detail_id_seq CASCADE');
        $this->addSql('DROP TABLE block_meta_detail');
    }
}
