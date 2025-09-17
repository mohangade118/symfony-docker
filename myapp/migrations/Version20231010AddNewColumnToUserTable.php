<?php

declare(strict_types=1);

namespace MyApp\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20231010AddNewColumnToUserTable extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add a new column "created_at" to the user table';
    }

    public function up(Schema $schema): void
    {
        // Add the created_at column to the user table
        $this->addSql('ALTER TABLE user ADD created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP');
    }

    public function down(Schema $schema): void
    {
        // Remove the created_at column from the user table
        $this->addSql('ALTER TABLE user DROP created_at');
    }
}
