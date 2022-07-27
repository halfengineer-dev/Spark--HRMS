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
class m220727_170743_add_updated_on_in_tbl_employee_package extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_package}}');
        if (! isset($table->columns['updated_on'])) {
            $this->addColumn('{{%employee_package}}', 'updated_on', $this->dateTime()
                ->defaultValue(null)
                ->after('created_on'));
        }
    }

    public function safeDown()
    {
        echo "m220727_170743_add_updated_on_in_tbl_employee_package migrating down by doing nothing....\n";
    }
}