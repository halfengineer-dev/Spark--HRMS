<?php
 
 


use yii\db\Migration;

class m191004_091028_alter_announcement_postUser extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_announcement_post_user` CHANGE `department_id` `department_id` INT(11) NULL DEFAULT NULL;
ALTER TABLE `tbl_announcement_post_user` CHANGE `user_id` `user_id` INT(11) NULL DEFAULT NULL;");
                                }
                
	public function safeDown()
	{

		echo "m191004_091028_alter_announcement_postUser migrating down by doing nothing....\n";

	}
}