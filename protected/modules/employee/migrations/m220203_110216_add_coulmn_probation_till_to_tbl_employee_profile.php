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
class m220203_110216_add_coulmn_probation_till_to_tbl_employee_profile extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('tbl_employee_profile');
        if (! isset($table->columns['probation_till'])) {
            $this->execute('ALTER TABLE `tbl_employee_profile`  ADD `probation_till` date DEFAULT NULL AFTER `resume_id`');
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('tbl_employee_profile');
        if (isset($table->columns['probation_till'])) {

            $this->execute('ALTER TABLE `tbl_employee_profile`  DROP `probation_till` date DEFAULT NULL');
        }
    }
}