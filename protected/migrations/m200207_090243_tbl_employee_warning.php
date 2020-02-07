<?php
 
 


use yii\db\Migration;

class m200207_090243_tbl_employee_warning extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_employee_warning` ADD `end_date` datetime NULL DEFAULT NULL AFTER `employee_id`;");
                                }
                
	public function safeDown()
	{

		echo "m200207_090243_tbl_employee_warning migrating down by doing nothing....\n";

	}
}