<?php
 
 


use yii\db\Migration;

class m200213_140230_tbl_qa_issue extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_qa_issue` ADD `url` VARCHAR(255) NULL DEFAULT NULL AFTER `frequency`;");
                                }
                
	public function safeDown()
	{

		echo "m200213_140230_tbl_qa_issue migrating down by doing nothing....\n";

	}
}