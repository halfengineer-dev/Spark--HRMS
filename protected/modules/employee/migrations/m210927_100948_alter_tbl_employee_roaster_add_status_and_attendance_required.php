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
class m210927_100948_alter_tbl_employee_roaster_add_status_and_attendance_required extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_roaster}}');
        if (! isset($table->columns['is_status_required'])) {
            $this->execute("ALTER TABLE `tbl_employee_roaster` ADD `is_status_required` tinyint(1) DEFAULT '1' AFTER `is_on_site`;");
        }
        if (! isset($table->columns['is_attendance_required'])) {
            $this->execute("ALTER TABLE `tbl_employee_roaster` ADD `is_attendance_required` tinyint(1) DEFAULT '1' AFTER `is_status_required`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_roaster}}');
        if (isset($table->columns['is_status_required'])) {
            $this->dropColumn('tbl_employee_roaster', 'is_status_required');
        }
        if (isset($table->columns['is_attendance_required'])) {
            $this->dropColumn('tbl_employee_roaster', 'is_attendance_required');
        }
    }
}