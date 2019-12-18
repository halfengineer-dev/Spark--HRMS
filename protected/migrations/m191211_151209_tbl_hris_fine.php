<?php
 
 


use yii\db\Migration;

class m191211_151209_tbl_hris_fine extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_hris_fine` ADD `user_id` INT(11) NULL DEFAULT NULL AFTER `description`;");
                                }
                
	public function safeDown()
	{

		echo "m191211_151209_tbl_hris_fine migrating down by doing nothing....\n";

	}
}