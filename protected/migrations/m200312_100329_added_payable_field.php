<?php
 
 


use yii\db\Migration;

class m200312_100329_added_payable_field extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_employee_roaster` ADD `is_payable` TINYINT(1) NULL DEFAULT '0' AFTER `no_saturday_working`;");
                                }
                
	public function safeDown()
	{

		echo "m200312_100329_added_payable_field migrating down by doing nothing....\n";

	}
}