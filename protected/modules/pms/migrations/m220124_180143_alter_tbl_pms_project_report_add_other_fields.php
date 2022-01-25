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
class m220124_180143_alter_tbl_pms_project_report_add_other_fields extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_project_report}}');
        if (! isset($table->columns['performance'])) {
            $this->execute("ALTER TABLE `tbl_pms_project_report` ADD `performance` text COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `demo_links`;");
        }
        if (! isset($table->columns['comment'])) {
            $this->execute("ALTER TABLE `tbl_pms_project_report` ADD `comment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `performance`;");
        }
        if (! isset($table->columns['next_action'])) {
            $this->execute("ALTER TABLE `tbl_pms_project_report` ADD `next_action` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `comment`;");
        }
        if (! isset($table->columns['current_status_id'])) {
            $this->execute("ALTER TABLE `tbl_pms_project_report` ADD `current_status_id` int(11) NOT NULL DEFAULT '0' AFTER `next_action`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_project_report}}');
        if (isset($table->columns['performance'])) {
            $this->dropColumn('{{%pms_project_report}}', 'performance');
        }
        if (isset($table->columns['comment'])) {
            $this->dropColumn('{{%pms_project_report}}', 'comment');
        }
        if (isset($table->columns['next_action'])) {
            $this->dropColumn('{{%pms_project_report}}', 'next_action');
        }
        if (isset($table->columns['current_status_id'])) {
            $this->dropColumn('{{%pms_project_report}}', 'current_status_id');
        }
    }
}