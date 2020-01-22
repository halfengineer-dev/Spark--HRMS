<?php
 
 


use yii\db\Migration;

class m200121_120131_tbl_attendance_holiday extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_attendance_holiday` CHANGE `type_id` `type_id` INT(11) NOT NULL DEFAULT '0';");
                                }
                
	public function safeDown()
	{

		echo "m200121_120131_tbl_attendance_holiday migrating down by doing nothing....\n";

	}
}