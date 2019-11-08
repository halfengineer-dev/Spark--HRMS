<?php
 
 


use yii\db\Migration;

class m191107_181112_increment_date extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_employee_package` ADD `effective_from_date` DATE NULL DEFAULT NULL AFTER `gratuity`;
ALTER TABLE `tbl_employee_package`  ADD `next_review_date` DATE NULL DEFAULT NULL  AFTER `state_id`;");
                                }
                
	public function safeDown()
	{

		echo "m191107_181112_increment_date migrating down by doing nothing....\n";

	}
}