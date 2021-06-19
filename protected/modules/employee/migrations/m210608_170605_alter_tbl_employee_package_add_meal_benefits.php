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
class m210608_170605_alter_tbl_employee_package_add_meal_benefits extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_package}}');
        if (! isset($table->columns['meal_benefits'])) {
            $this->execute("ALTER TABLE `tbl_employee_package` ADD `meal_benefits` int(11) DEFAULT 0 AFTER `loyalty_bonus`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_package}}');
        if (isset($table->columns['meal_benefits'])) {
            $this->dropColumn('tbl_employee_package', 'meal_benefits');
        }
    }
}