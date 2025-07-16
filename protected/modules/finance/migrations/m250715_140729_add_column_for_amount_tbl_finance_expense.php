<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
use yii\db\Migration;

/**
 * php console.php module/migrate
 */
class m250715_140729_add_column_for_amount_tbl_finance_expense extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%finance_expense}}');

        if (! isset($table->columns['cgst'])) {
            $this->execute("ALTER TABLE `tbl_finance_expense` ADD COLUMN `cgst` int(32) NOT NULL DEFAULT '0' AFTER `amount`;");
        }
        if (! isset($table->columns['sgst'])) {
            $this->execute("ALTER TABLE `tbl_finance_expense` ADD COLUMN `sgst` int(32) NOT NULL DEFAULT '0' AFTER `cgst`;");
        }
        if (! isset($table->columns['igst'])) {
            $this->execute("ALTER TABLE `tbl_finance_expense` ADD COLUMN `igst` int(32) NOT NULL DEFAULT '0' AFTER `sgst`;");
        }
        if (! isset($table->columns['tds'])) {
            $this->execute("ALTER TABLE `tbl_finance_expense` ADD COLUMN `tds` int(32) NOT NULL DEFAULT '0' AFTER `igst`;");
        }
    }

    public function safeDown()
    {
        echo "m250715_140729_add_column_for_amount_tbl_finance_expense migrating down by doing nothing....\n";
    }
}