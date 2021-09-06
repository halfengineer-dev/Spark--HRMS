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
class m210906_090953_alter_tbl_attendance_record_add_actual_time_field extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%attendance_record}}');
        if (! isset($table->columns['actual_time'])) {
            $this->execute("ALTER TABLE `tbl_attendance_record` ADD `actual_time` int(11) DEFAULT NULL AFTER `total_time`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%attendance_record}}');
        if (isset($table->columns['actual_time'])) {
            $this->dropColumn('tbl_attendance_record', 'actual_time');
        }
    }
}