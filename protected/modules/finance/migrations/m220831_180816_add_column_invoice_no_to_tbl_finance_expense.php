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
class m220831_180816_add_column_invoice_no_to_tbl_finance_expense extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%finance_expense}}');
        if (! isset($table->columns['invoice_no'])) {
            $this->addColumn('{{%finance_expense}}', 'invoice_no', $this->string(64)
                ->defaultValue(null)
                ->after('recurring_type_id'));
        }
        if (! isset($table->columns['billing_date'])) {
            $this->addColumn('{{%finance_expense}}', 'billing_date', $this->date()
                ->defaultValue(null)
                ->after('invoice_no'));
        }
        if (! isset($table->columns['customer_account'])) {
            $this->addColumn('{{%finance_expense}}', 'customer_account', $this->string(64)
                ->defaultValue(null)
                ->after('billing_date'));
        }
    }

    public function safeDown()
    {
        echo "m220831_180816_add_column_invoice_no_to_tbl_finance_expense migrating down by doing nothing....\n";
    }
}