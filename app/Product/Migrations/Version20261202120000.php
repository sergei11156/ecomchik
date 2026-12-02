<?php

declare(strict_types=1);

namespace App\Product\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261202120000 extends AbstractMigration
{
    private const int MAX_INTEGER = (1 << 31) - 1;

    public function getDescription(): string
    {
        return 'Store product prices as integer minor currency units';
    }

    public function up(Schema $schema): void
    {
        // Refuse to round or truncate existing prices during conversion.
        $this->addSql(sprintf('ALTER TABLE product ADD CONSTRAINT product_price_convertible CHECK (price >= 0 AND price <= %d AND price = trunc(price))', self::MAX_INTEGER));
        $this->addSql('ALTER TABLE product ALTER COLUMN price TYPE INTEGER USING price::integer');
        $this->addSql('ALTER TABLE product DROP CONSTRAINT product_price_convertible');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE product ALTER COLUMN price TYPE DOUBLE PRECISION');
    }
}
