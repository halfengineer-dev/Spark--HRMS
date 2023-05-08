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
class m230508_170554_alter_table_tbl_pms_task_add_responsible_user_id extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_task}}');

        if (! isset($table->columns['responsible_user_id'])) {
            $this->execute("ALTER TABLE `tbl_pms_task` ADD `responsible_user_id` int(11) DEFAULT NULL AFTER `assign_to_id`");
        }
    }

    public function safeDown()
    {
        echo "m230508_170554_alter_table_tbl_pms_task_add_responsible_user_id migrating down by doing nothing....\n";
    }
}