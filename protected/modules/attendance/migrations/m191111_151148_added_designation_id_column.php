<?php
 
 


use yii\db\Migration;

class m191111_151148_added_designation_id_column extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_employee_package` ADD `designation_id` INT NOT NULL AFTER `gratuity`;");
                                }
                
	public function safeDown()
	{

		echo "m191111_151148_added_designation_id_column migrating down by doing nothing....\n";

	}
}