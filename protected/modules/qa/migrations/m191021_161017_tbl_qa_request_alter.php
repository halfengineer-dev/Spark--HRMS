<?php
 
 


use yii\db\Migration;

class m191021_161017_tbl_qa_request_alter extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_qa_request` ADD `actual_time` INT(11) NOT NULL AFTER `end_date`;");
                                }
                
	public function safeDown()
	{

		echo "m191021_161017_tbl_qa_request_alter migrating down by doing nothing....\n";

	}
}