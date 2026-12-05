<?php
/**
 * Removes everything the module stored. Product prices are left as they are.
 */
declare(strict_types=1);

namespace BlackAha\DynamicPricing\Setup;

use BlackAha\DynamicPricing\Model\Ledger;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;
use Magento\Framework\Setup\UninstallInterface;

/**
 * Drops the module's tables and deletes its settings on module:uninstall.
 */
class Uninstall implements UninstallInterface
{
    /**
     * Removes the module's tables, flags and configuration values.
     *
     * @param SchemaSetupInterface $setup
     * @param ModuleContextInterface $context
     * @return void
     */
    public function uninstall(SchemaSetupInterface $setup, ModuleContextInterface $context): void
    {
        $setup->startSetup();
        $connection = $setup->getConnection();

        $connection->dropTable($setup->getTable(Ledger::LEDGER_TABLE));
        $connection->dropTable($setup->getTable(Ledger::NONCE_TABLE));
        $connection->delete($setup->getTable('flag'), ['flag_code LIKE ?' => 'blackaha_dynamic_pricing_%']);
        $connection->delete($setup->getTable('core_config_data'), ['path LIKE ?' => 'blackaha_dynamic_pricing/%']);

        $setup->endSetup();
    }
}
