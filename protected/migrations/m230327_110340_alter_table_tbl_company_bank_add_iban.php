<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
use yii\db\Migration;

/**
 * php console.php module/migrate
 */
class m230327_110340_alter_table_tbl_company_bank_add_iban extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%company_bank}}');

        if (! isset($table->columns['iban'])) {
            $this->execute("ALTER TABLE `tbl_company_bank` ADD `iban` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `bank_name`");
        }

        
        $table_company = Yii::$app->db->schema->getTableSchema('{{%company}}');
        
        if (isset($table_company->columns['iban'])) {
            $this->execute("ALTER TABLE `tbl_company` DROP COLUMN `iban`");
        }
    }

    public function safeDown()
    {
        echo "m230327_110340_alter_table_tbl_company_bank_add_iban migrating down by doing nothing....\n";
    }
}