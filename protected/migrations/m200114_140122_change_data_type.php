<?php
 
 


use yii\db\Migration;

class m200114_140122_change_data_type extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_payroll_transfer` CHANGE `month` `month` VARCHAR(11) NULL DEFAULT NULL;");
                                }
                
	public function safeDown()
	{

		echo "m200114_140122_change_data_type migrating down by doing nothing....\n";

	}
}