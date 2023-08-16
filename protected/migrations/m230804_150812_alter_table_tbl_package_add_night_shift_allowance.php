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
class m230804_150812_alter_table_tbl_package_add_night_shift_allowance extends Migration
{

    public function safeUp()
    {
        $table_ticket = Yii::$app->db->schema->getTableSchema('{{%employee_package}}');
        if (! isset($table_ticket->columns['night_shift_allowance'])) {
            $this->execute("ALTER TABLE `tbl_employee_package` ADD   `night_shift_allowance` int(11) DEFAULT 0 AFTER `stipend`");
        }
    }

    public function safeDown()
    {
        //echo "m230804_150812_alter_table_tbl_package_add_night_shift_allowance migrating down by doing nothing....\n";
    }
}