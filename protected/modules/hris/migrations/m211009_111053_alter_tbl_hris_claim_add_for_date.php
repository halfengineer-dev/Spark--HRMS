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
class m211009_111053_alter_tbl_hris_claim_add_for_date extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%hris_claim}}');

        if (! isset($table->columns['for_date'])) {
            $this->execute("ALTER TABLE `tbl_hris_claim` ADD `for_date` date DEFAULT NULL AFTER `date`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%hris_claim}}');

        if (isset($table->columns['for_date'])) {
            $this->dropColumn('tbl_hris_claim', 'for_date');
        }
    }
}