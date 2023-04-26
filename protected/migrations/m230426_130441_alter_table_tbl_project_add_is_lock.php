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
class m230426_130441_alter_table_tbl_project_add_is_lock extends Migration
{

    public function safeUp()
    {
        $table_ticket = Yii::$app->db->schema->getTableSchema('{{%pms_project}}');
        if (! isset($table_ticket->columns['is_lock'])) {
            $this->execute("ALTER TABLE `tbl_pms_project` ADD  `is_lock` int(11) NOT NULL DEFAULT '0' AFTER `conclusion`");
        }
    }

    public function safeDown()
    {
        echo "m230426_130441_alter_table_tbl_project_add_is_lock migrating down by doing nothing....\n";
    }
}