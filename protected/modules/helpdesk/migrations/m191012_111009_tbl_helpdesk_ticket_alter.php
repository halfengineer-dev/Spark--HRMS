<?php
 
 


use yii\db\Migration;

class m191012_111009_tbl_helpdesk_ticket_alter extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_helpdesk_ticket` CHANGE `actual_time` `actual_time` INT(11) NULL DEFAULT NULL;
ALTER TABLE `tbl_helpdesk_ticket` CHANGE `created_on` `created_on` DATETIME NOT NULL;");
                                }
                
	public function safeDown()
	{

		echo "m191012_111009_tbl_helpdesk_ticket_alter migrating down by doing nothing....\n";

	}
}