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
class m220107_120135_add_column_vendor_id_to_tbl_finance_expense extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%finance_expense}}');
        if (! isset($table->columns['vendor_id'])) {
            $this->addColumn('{{%finance_expense}}', 'vendor_id', $this->integer(11)
                ->defaultValue(null)
                ->after('check_no'));
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%finance_expense}}');
        if (isset($table->columns['vendor_id'])) {
            $this->dropColumn('{{%finance_expense}}', 'vendor_id', $this->integer(11));
        }
    }
}