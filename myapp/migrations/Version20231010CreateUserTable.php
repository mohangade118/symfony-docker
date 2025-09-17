<?php

declare(strict_types=1);

namespace MyApp\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20231010CreateUserTable extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create user table with id, username, email, and password fields';
    }

    public function up(Schema $schema): void
    {
        // Create the user table
        $this->addSql('CREATE TABLE user (
            id INT AUTO_INCREMENT NOT NULL,
            username VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            password VARCHAR(255) NOT NULL,
            PRIMARY KEY(id)
        )');
    }

    public function down(Schema $schema): void
    {
        // Drop the user table
        $this->addSql('DROP TABLE user');
    }
}
