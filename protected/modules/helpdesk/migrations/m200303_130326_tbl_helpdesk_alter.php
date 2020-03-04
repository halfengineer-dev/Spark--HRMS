<?php
 
 


use yii\db\Migration;

class m200303_130326_tbl_helpdesk_alter extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_helpdesk_ticket` ADD `planned_start_date` DATETIME NULL DEFAULT NULL AFTER `priority_id`;
ALTER TABLE `tbl_helpdesk_ticket` ADD `planned_end_date` DATETIME NULL DEFAULT NULL AFTER `planned_start_date`;
ALTER TABLE `tbl_helpdesk_permission` ADD `planned_start_date` DATETIME NULL DEFAULT NULL AFTER `priority_id`;
ALTER TABLE `tbl_helpdesk_permission` ADD `planned_end_date` DATETIME NULL DEFAULT NULL AFTER `planned_start_date`;");
                                }
                
	public function safeDown()
	{

		echo "m200303_130326_tbl_helpdesk_alter migrating down by doing nothing....\n";

	}
}