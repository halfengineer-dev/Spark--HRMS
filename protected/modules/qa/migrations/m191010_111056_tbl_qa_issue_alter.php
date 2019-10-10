<?php
 
 


use yii\db\Migration;

class m191010_111056_tbl_qa_issue_alter extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_qa_issue` ADD `priority_id` int(11) NOT NULL DEFAULT '0' AFTER `description`;");
                                }
                
	public function safeDown()
	{

		echo "m191010_111056_tbl_qa_issue_alter migrating down by doing nothing....\n";

	}
}