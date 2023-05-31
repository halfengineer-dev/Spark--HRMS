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
class m230531_140543_alter_table_tbl_task_add_new_column_git_commit_required extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_task}}');

        if (! isset($table->columns['git_commit_required'])) {
            $this->execute("ALTER TABLE `tbl_pms_task` ADD `git_commit_required` tinyint(1) NOT NULL DEFAULT '0' AFTER `project_id`");
        }
    }

    public function safeDown()
    {
        echo "m230531_140543_alter_table_tbl_task_add_new_column_git_commit_required migrating down by doing nothing....\n";
    }
}