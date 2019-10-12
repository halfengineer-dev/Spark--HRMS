<?php
 
 


use yii\db\Migration;

class m191012_101048_tbl_pms_milestone_alter extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_pms_milestone` ADD `code` int(11) NOT NULL ;
ALTER TABLE `tbl_pms_milestone` CHANGE `currency_type` `currency_type_id` INT(11) NOT NULL DEFAULT '1';");
                                }
                
	public function safeDown()
	{

		echo "m191012_101048_tbl_pms_milestone_alter migrating down by doing nothing....\n";

	}
}