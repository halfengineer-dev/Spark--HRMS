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
class m231120_171151_alter_table_tbl_company_bank_add_country_column extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%company_bank}}');

        if (! isset($table->columns['country'])) {
            $this->execute("ALTER TABLE `tbl_company_bank` ADD `country` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL AFTER `address`");
        }
    }

    public function safeDown()
    {
        // echo "m231120_171151_alter_table_tbl_company_bank_add_company_id migrating down by doing nothing....\n";
    }
}