<?php
 
 


use yii\db\Migration;

class m200213_130224_tbl_qa_issue extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_qa_issue` ADD `frequency` INT(11) NOT NULL DEFAULT '0' AFTER `type_id`;");
                                }
                
	public function safeDown()
	{

		echo "m200213_130224_tbl_qa_issue migrating down by doing nothing....\n";

	}
}