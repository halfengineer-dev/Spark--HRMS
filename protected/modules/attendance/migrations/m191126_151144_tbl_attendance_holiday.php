<?php
 
 


use yii\db\Migration;

class m191126_151144_tbl_attendance_holiday extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_attendance_holiday` ADD `type_id` INT(11) NOT NULL  AFTER `id`;");
                                }
                
	public function safeDown()
	{

		echo "m191126_151144_tbl_attendance_holiday migrating down by doing nothing....\n";

	}
}