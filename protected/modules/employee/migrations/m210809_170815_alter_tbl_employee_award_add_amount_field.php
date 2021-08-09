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
class m210809_170815_alter_tbl_employee_award_add_amount_field extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_award}}');
        if (! isset($table->columns['amount'])) {
            $this->execute("ALTER TABLE `tbl_employee_award` ADD `amount` varchar(128) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0' AFTER `employee_id`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_award}}');
        if (isset($table->columns['amount'])) {
            $this->dropColumn('employee_award', 'amount');
        }
    }
}