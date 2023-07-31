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
class m230728_180739_alter_table_tbl_review_feedback_add_updated_on extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%review_feedback}}');

        if (! isset($table->columns['updated_on'])) {
            $this->execute("ALTER TABLE `tbl_review_feedback` ADD `updated_on` datetime DEFAULT NULL AFTER `created_on`");
        }
    }

    public function safeDown()
    {
        // echo "m230728_180739_alter_table_tbl_review_feedback_add_updated_on migrating down by doing nothing....\n";
    }
}