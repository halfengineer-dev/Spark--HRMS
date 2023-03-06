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
class m230306_110334_alter_table_tbl_attendance_record_add_is_sick extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%attendance_record}}');
        
        if (! isset($table->columns['is_sick'])) {
            $this->execute("ALTER TABLE `tbl_attendance_record` ADD `is_sick` int(11) NOT NULL DEFAULT '0' AFTER `shift_type_id`");
        }
    }

    public function safeDown()
    {
        echo "m230306_110334_alter_table_tbl_attendance_record_add_is_sick migrating down by doing nothing....\n";
    }
}