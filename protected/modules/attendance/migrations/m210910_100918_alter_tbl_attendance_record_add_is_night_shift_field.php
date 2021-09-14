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
class m210910_100918_alter_tbl_attendance_record_add_is_night_shift_field extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%attendance_record}}');
        if (! isset($table->columns['is_night_shift'])) {
            $this->execute("ALTER TABLE `tbl_attendance_record` ADD `is_night_shift` tinyint(1) NOT NULL DEFAULT '0' AFTER `is_verified`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%attendance_record}}');
        if (isset($table->columns['is_night_shift'])) {
            $this->dropColumn('tbl_attendance_record', 'is_night_shift');
        }
    }
}