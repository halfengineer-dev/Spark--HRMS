<?php
use yii\db\Migration;

class m200502_180233_tbl_pms_platform_alter extends Migration
{

    public function safeUp()
    {
        $this->execute("
ALTER TABLE `tbl_pms_project_platform` ADD `git_node_id` INT NULL AFTER `project_id`, ADD `git_project_id` INT NULL AFTER `git_node_id`; ");
    }

    public function safeDown()
    {
        echo "m200502_180233_tbl_pms_platform_alter migrating down by doing nothing....\n";
    }
}