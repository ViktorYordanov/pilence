<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261223100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Sync the schema with the entity mapping: index names, project_image.uploaded_at default, required tool names';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE project_tag RENAME INDEX IDX_PROJECT_TAG TO IDX_91F26D60BAD26311');
        $this->addSql('ALTER TABLE project_tool RENAME INDEX IDX_5F96D11A166D1F9C TO IDX_1962F6C9166D1F9C');
        $this->addSql('ALTER TABLE project_tool RENAME INDEX IDX_5F96D11A8F7B22E1 TO IDX_1962F6C98F7B22CC');
        $this->addSql('ALTER TABLE project_image RENAME INDEX IDX_E4A33D3C166D1F9C TO IDX_D6680DC1166D1F9C');
        $this->addSql('ALTER TABLE project_image CHANGE uploaded_at uploaded_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');

        // Fill any missing tool name from the other language, so NOT NULL can be applied
        $this->addSql('UPDATE tool SET name_bg = COALESCE(name_bg, name_en, \'\'), name_en = COALESCE(name_en, name_bg, \'\') WHERE name_bg IS NULL OR name_en IS NULL');
        $this->addSql('ALTER TABLE tool CHANGE name_bg name_bg VARCHAR(255) NOT NULL, CHANGE name_en name_en VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE tool CHANGE name_bg name_bg VARCHAR(255) DEFAULT NULL, CHANGE name_en name_en VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE project_image CHANGE uploaded_at uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE project_image RENAME INDEX IDX_D6680DC1166D1F9C TO IDX_E4A33D3C166D1F9C');
        $this->addSql('ALTER TABLE project_tool RENAME INDEX IDX_1962F6C98F7B22CC TO IDX_5F96D11A8F7B22E1');
        $this->addSql('ALTER TABLE project_tool RENAME INDEX IDX_1962F6C9166D1F9C TO IDX_5F96D11A166D1F9C');
        $this->addSql('ALTER TABLE project_tag RENAME INDEX IDX_91F26D60BAD26311 TO IDX_PROJECT_TAG');
    }
}
