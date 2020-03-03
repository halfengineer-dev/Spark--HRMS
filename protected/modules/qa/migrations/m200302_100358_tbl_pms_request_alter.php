<?php
 
 


use yii\db\Migration;

class m200302_100358_tbl_pms_request_alter extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_qa_request` ADD `planned_start_date` DATETIME NULL DEFAULT NULL AFTER `check_date`;
ALTER TABLE `tbl_qa_request` ADD `planned_end_date` DATETIME NULL DEFAULT NULL AFTER `planned_start_date`;");
                                }
                
	public function safeDown()
	{

		echo "m200302_100358_tbl_pms_request_alter migrating down by doing nothing....\n";

	}
}