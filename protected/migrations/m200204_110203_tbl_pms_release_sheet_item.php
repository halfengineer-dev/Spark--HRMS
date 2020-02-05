<?php
 
 


use yii\db\Migration;

class m200204_110203_tbl_pms_release_sheet_item extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_pms_release_sheet_item` ADD `milestone_id` INT(11) NULL DEFAULT NULL AFTER `project_id`;");
                                }
                
	public function safeDown()
	{

		echo "m200204_110203_tbl_pms_release_sheet_item migrating down by doing nothing....\n";

	}
}