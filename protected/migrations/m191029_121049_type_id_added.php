<?php
 
 


use yii\db\Migration;

class m191029_121049_type_id_added extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_department` ADD `type_id` INT(11) NULL DEFAULT '1' AFTER `state_id`;");
                                }
                
	public function safeDown()
	{

		echo "m191029_121049_type_id_added migrating down by doing nothing....\n";

	}
}