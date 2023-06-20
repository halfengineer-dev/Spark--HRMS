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
class m230612_170637_alter_table_tbl_attendance_record_add_new_column_warning extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%attendance_record}}');

        if (! isset($table->columns['warning'])) {
            $this->execute("ALTER TABLE `tbl_attendance_record` ADD `warning` int(11) DEFAULT NULL AFTER `roaster_id`");
        }
    }

    public function safeDown()
    {
        echo "m230612_170637_alter_table_tbl_attendance_record_add_new_column_warning migrating down by doing nothing....\n";
    }
}