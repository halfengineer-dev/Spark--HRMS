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
class m260407_102252_add_column_gst_number_to_tbl_finance_vendor extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%finance_vendor}}');

        if (! isset($table->columns['gst_number'])) {
            $this->execute("ALTER TABLE `tbl_finance_vendor` ADD COLUMN `gst_number` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `email`;");
        }
    }

    public function safeDown()
    {
        echo "m260407_102252_add_column_gst_number_to_tbl_finance_vendor migrating down by doing nothing....\n";
    }
}
