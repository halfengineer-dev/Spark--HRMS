<?php
 
 


use yii\db\Migration;

class m191101_181129_tbl_attendance_access_card_alter extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_attendance_access_card` CHANGE `create_time` `created_on` DATETIME NOT NULL;
ALTER TABLE `tbl_attendance_access_card` CHANGE `create_user_id` `created_by_id` INT(11) NULL DEFAULT NULL;");
                                }
                
	public function safeDown()
	{

		echo "m191101_181129_tbl_attendance_access_card_alter migrating down by doing nothing....\n";

	}
}