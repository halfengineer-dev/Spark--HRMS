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
class m210730_100753_alter_tbl_pms_project_add_git_enabled_and_time_tracker_required extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_project}}');
        if (! isset($table->columns['git_enabled'])) {
            $this->execute("ALTER TABLE `tbl_pms_project` ADD `git_enabled` tinyint(1) DEFAULT '1' AFTER `manager_id`;");
        }
        if (! isset($table->columns['time_tracker_required'])) {
            $this->execute("ALTER TABLE `tbl_pms_project` ADD `time_tracker_required` tinyint(1) DEFAULT '1' AFTER `git_enabled`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_project}}');
        if (isset($table->columns['git_enabled'])) {
            $this->dropColumn('tbl_pms_project', 'git_enabled');
        }
        if (isset($table->columns['time_tracker_required'])) {
            $this->dropColumn('tbl_pms_project', 'time_tracker_required');
        }
    }
}