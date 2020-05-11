<?php
use yii\db\Migration;

class m200511_140240_tbl_feed_index extends Migration
{

    public function safeUp()
    {
        $this->execute("
ALTER TABLE `tbl_feed` ADD INDEX(`project_id`); 
ALTER TABLE `tbl_gitlab_commit` ADD INDEX(`task_id`); 
ALTER TABLE `tbl_qa_request` ADD INDEX(`project_id`); 
ALTER TABLE `tbl_qa_request` ADD INDEX(`state_id`); 
ALTER TABLE `tbl_qa_request` ADD INDEX(`assign_to_id`); 
ALTER TABLE `tbl_attendance_record` ADD INDEX(`state_id`); 
ALTER TABLE `tbl_attendance_record` ADD INDEX(`day`); 
ALTER TABLE `tbl_pms_project` ADD INDEX(`state_id`); 
ALTER TABLE `tbl_pms_project` ADD INDEX(`manager_id`); 
ALTER TABLE `tbl_pms_task` ADD INDEX(`created_on`); 
ALTER TABLE `tbl_file` ADD INDEX(`created_by_id`); 


ALTER TABLE `tbl_payroll_salary_sheet` ADD INDEX(`state_id`); 
ALTER TABLE `tbl_payroll_transfer_item` ADD INDEX(`state_id`); 

ALTER TABLE `tbl_workflow_approval` ADD INDEX(`state_id`); 
ALTER TABLE `tbl_workflow_approval` ADD INDEX(`model_id`); 
ALTER TABLE `tbl_workflow_type` ADD INDEX(`state_id`); 
ALTER TABLE `tbl_workflow_rule` ADD INDEX(`state_id`); 
ALTER TABLE `tbl_workflow_type` ADD INDEX(`model_type`); 
");
    }

    public function safeDown()
    {
        echo "m200215_140240_tbl_feed migrating down by doing nothing....\n";
    }
}