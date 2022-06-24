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
class m220624_190622_add_column_event_id_to_tbl_employee_award extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%employee_award}}');
        if (! isset($table->columns['event_id'])) {
            $this->execute("ALTER TABLE `tbl_employee_award` ADD `event_id` INT(11) NULL AFTER `remark`;");
        }
    }

    public function safeDown()
    {
        $this->execute("");
    }
}