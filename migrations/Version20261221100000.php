<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Data di rogito prevista della pratica (eb_practice.expected_deed_date).
 */
final class Version20261221100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Pratica: data di rogito prevista';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE eb_practice ADD expected_deed_date DATE DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE eb_practice DROP expected_deed_date');
    }
}
