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
class m220810_150801_alter_table_tbl_employee_package_add_stipend extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%employee_package}}');
        if (! isset($table->columns['stipend'])) {
            $this->addColumn('{{%employee_package}}', 'stipend', $this->integer()
                ->after('gratuity')
                ->defaultValue(0));
        }
    }

    public function safeDown()
    {
        echo "m220810_150801_alter_table_tbl_employee_package_add_stipend migrating down by doing nothing....\n";
    }
}