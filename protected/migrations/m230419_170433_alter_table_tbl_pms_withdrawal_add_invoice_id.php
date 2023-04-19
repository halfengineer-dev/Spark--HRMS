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
class m230419_170433_alter_table_tbl_pms_withdrawal_add_invoice_id extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_withdrawal}}');

        if (! isset($table->columns['invoice_id'])) {
            $this->execute("ALTER TABLE `tbl_pms_withdrawal` ADD `invoice_id` int(11) DEFAULT NULL AFTER `company_id`");
        }
    }

    public function safeDown()
    {
        echo "m230419_170433_alter_table_tbl_pms_withdrawal_add_invoice_id migrating down by doing nothing....\n";
    }
}