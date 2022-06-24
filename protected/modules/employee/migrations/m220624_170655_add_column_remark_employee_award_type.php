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
class m220624_170655_add_column_remark_employee_award_type extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%employee_award_type}}');
        if (! isset($table->columns['description'])) {
            $this->execute("ALTER TABLE {{%employee_award_type}} ADD `description` TEXT NULL AFTER `title`;");
        }
    }

    public function safeDown()
    {
        $this->execute("");
    }
}