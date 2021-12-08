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
class m211207_141255_alter_tbl_employee_vehicle_add_parking_slot_id extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_vehicle}}');
        if (! isset($table->columns['parking_slot_id'])) {
            $this->execute("ALTER TABLE `tbl_employee_vehicle` ADD `parking_slot_id` int(11) NOT NULL DEFAULT '0' AFTER `company_id`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_vehicle}}');
        if (isset($table->columns['parking_slot_id'])) {
            $this->dropColumn('tbl_employee_vehicle', 'parking_slot_id');
        }
    }
}