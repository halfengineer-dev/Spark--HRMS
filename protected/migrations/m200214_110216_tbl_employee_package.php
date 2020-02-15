<?php
 
 


use yii\db\Migration;

class m200214_110216_tbl_employee_package extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_employee_package`  ADD `lock_date` DATE NULL DEFAULT NULL  AFTER `effective_from_date`;");
                                }
                
	public function safeDown()
	{

		echo "m200214_110216_tbl_employee_package migrating down by doing nothing....\n";

	}
}