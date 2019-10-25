<?php
 
 


use yii\db\Migration;

class m190906_160939_altr_employee_package extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_employee_package` ADD `pt` INT(11) NULL DEFAULT '0' AFTER `insurance`;
ALTER TABLE `tbl_employee_package` ADD `gratuity` INT(11) NULL DEFAULT '0' AFTER `pt`;");
                                }
                
	public function safeDown()
	{

		echo "m190906_160939_altr_employee_package migrating down by doing nothing....\n";

	}
}