<?php
 
 


use yii\db\Migration;

class m191126_151128_tbl_attendance_holiday extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_attendance_holiday` ADD `state_id` INT(11) NOT NULL DEFAULT '0' AFTER `is_working` , ADD `created_on` datetime AFTER `state_id` ;");
                                }
                
	public function safeDown()
	{

		echo "m191126_151128_tbl_attendance_holiday migrating down by doing nothing....\n";

	}
}