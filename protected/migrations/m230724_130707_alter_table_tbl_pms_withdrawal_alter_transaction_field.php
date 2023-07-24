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
class m230724_130707_alter_table_tbl_pms_withdrawal_alter_transaction_field extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_withdrawal}}');
        
        if (isset($table->columns['transaction'])) {
            $this->execute("ALTER TABLE `tbl_pms_withdrawal` CHANGE `transaction`  `transaction` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL;");
        }
        
    }

    public function safeDown()
    {
        echo "m230724_130707_alter_table_tbl_pms_withdrawal_alter_transaction_field migrating down by doing nothing....\n";
    }
}