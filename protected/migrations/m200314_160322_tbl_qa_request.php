<?php
 
 


use yii\db\Migration;

class m200314_160322_tbl_qa_request extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_qa_request` ADD `estimated_time` INT(11) NOT NULL AFTER `end_date`;");
                                }
                
	public function safeDown()
	{

                $this->execute("");

	}
}