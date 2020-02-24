<?php
 
 


use yii\db\Migration;

class m200221_180213_tbl_pms_milestone extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_pms_milestone` ADD `type_id` INT NULL DEFAULT '0' AFTER `state_id`;
ALTER TABLE `tbl_pms_milestone` ADD `estimated_time` INT(11) NULL DEFAULT NULL AFTER `state_id`;");
                                }
                
	public function safeDown()
	{

		echo "m200221_180213_tbl_pms_milestone migrating down by doing nothing....\n";

	}
}