<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261222100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add cascade delete to project_tool foreign keys';
    }

    public function up(Schema $schema): void
    {
        // Drop existing foreign keys
        $this->addSql('ALTER TABLE project_tool DROP FOREIGN KEY FK_5F96D11A166D1F9C');
        $this->addSql('ALTER TABLE project_tool DROP FOREIGN KEY FK_5F96D11A8F7B22E1');

        // Re-create with CASCADE DELETE
        $this->addSql('ALTER TABLE project_tool ADD CONSTRAINT FK_5F96D11A166D1F9C FOREIGN KEY (project_id) REFERENCES project (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE project_tool ADD CONSTRAINT FK_5F96D11A8F7B22E1 FOREIGN KEY (tool_id) REFERENCES tool (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // Drop CASCADE DELETE foreign keys
        $this->addSql('ALTER TABLE project_tool DROP FOREIGN KEY FK_5F96D11A166D1F9C');
        $this->addSql('ALTER TABLE project_tool DROP FOREIGN KEY FK_5F96D11A8F7B22E1');

        // Re-create without CASCADE DELETE
        $this->addSql('ALTER TABLE project_tool ADD CONSTRAINT FK_5F96D11A166D1F9C FOREIGN KEY (project_id) REFERENCES project (id)');
        $this->addSql('ALTER TABLE project_tool ADD CONSTRAINT FK_5F96D11A8F7B22E1 FOREIGN KEY (tool_id) REFERENCES tool (id)');
    }
}
