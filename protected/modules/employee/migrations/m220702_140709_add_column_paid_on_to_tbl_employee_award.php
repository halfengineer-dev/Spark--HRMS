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
class m220702_140709_add_column_paid_on_to_tbl_employee_award extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_award}}');
        if (! isset($table->columns['paid_on'])) {
            $this->addColumn('{{%employee_award}}', 'paid_on', $this->dateTime()
                ->null()
                ->after('created_on'));
        }
    }

    public function safeDown()
    {
        $this->execute("");
    }
}