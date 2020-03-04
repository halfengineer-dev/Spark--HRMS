<?php
 
 


use yii\db\Migration;

class m200304_120307_tbl_employee_roaster extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_employee_roaster` ADD `effective_from_date` DATE NOT NULL DEFAULT '2020-01-01' AFTER `working_hours`;
ALTER TABLE `tbl_employee_roaster` ADD `effective_till_date` DATE DEFAULT NULL AFTER `effective_from_date`;");
                                }
                
	public function safeDown()
	{

		echo "m200304_120307_tbl_employee_roaster migrating down by doing nothing....\n";

	}
}