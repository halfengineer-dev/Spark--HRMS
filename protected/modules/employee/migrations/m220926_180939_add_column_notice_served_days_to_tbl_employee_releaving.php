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
class m220926_180939_add_column_notice_served_days_to_tbl_employee_releaving extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_relieve}}');
        if (! isset($table->columns['notice_served_days'])) {
            $this->addColumn('{{%employee_relieve}}', 'notice_served_days', $this->string(8)
                ->defaultValue(0)
                ->after('clearance_list'));
        }
    }

    public function safeDown()
    {
        echo "m220926_180939_add_column_notice_served_days_to_tbl_employee_releaving migrating down by doing nothing....\n";
    }
}