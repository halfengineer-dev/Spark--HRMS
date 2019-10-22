<?php
 
 


use yii\db\Migration;

class m191021_191032_permission extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_helpdesk_permission` ADD `actual_time` INT(11) NOT NULL AFTER `end_date`;");
                                }
                
	public function safeDown()
	{

		echo "m191021_191032_permission migrating down by doing nothing....\n";

	}
}