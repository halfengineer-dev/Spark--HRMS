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
class m230504_110529_alter_tbl_pms_withdrawal_add_payment_link extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_withdrawal}}');
        
        if (! isset($table->columns['payment_link'])) {
            $this->execute("ALTER TABLE `tbl_pms_withdrawal` ADD  `payment_link` varchar(255) DEFAULT NULL AFTER `converted_on`");
        }
    }

    public function safeDown()
    {
        echo "m230504_110529_alter_tbl_pms_withdrawal_add_payment_link migrating down by doing nothing....\n";
    }
}