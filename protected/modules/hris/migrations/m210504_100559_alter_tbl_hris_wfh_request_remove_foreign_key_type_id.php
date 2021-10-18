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
class m210504_100559_alter_tbl_hris_wfh_request_remove_foreign_key_type_id extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%hris_wfh_request}}');

        if (! isset($table->columns['approved_on'])) {
            $this->execute("ALTER TABLE `tbl_hris_wfh_request` ADD `approved_on` datetime DEFAULT NULL AFTER `created_on`;");
        }

        if (! isset($table->columns['completed_on'])) {
            $this->execute("ALTER TABLE `tbl_hris_wfh_request` ADD `completed_on` datetime DEFAULT NULL AFTER `approved_on`;");
        }
        if (isset($table->foreignKeys['fk_hris_wfh_request_type_id'])) {
            $this->dropForeignKey('`fk_hris_wfh_request_type_id`', 'tbl_hris_wfh_request');
        }
    }

    public function safeDown()
    {
        echo "m210504_100559_alter_tbl_hris_wfh_request_remove_foreign_key_type_id migrating down by doing nothing....\n";
    }
}