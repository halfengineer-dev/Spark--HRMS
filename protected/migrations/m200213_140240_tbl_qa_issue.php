<?php
 
 


use yii\db\Migration;

class m200213_140240_tbl_qa_issue extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_qa_issue` ADD `steps_to_reproduce` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL AFTER `url`;");
                                }
                
	public function safeDown()
	{

		echo "m200213_140240_tbl_qa_issue migrating down by doing nothing....\n";

	}
}