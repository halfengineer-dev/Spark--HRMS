<?php
 
 


use yii\db\Migration;

class m200208_160251_delete_transfer extends Migration{
    public function safeUp()
	{
                                    $this->execute("DELETE FROM `tbl_payroll_transfer_item` where month = '2019-12'");
                                }
                
	public function safeDown()
	{

		echo "m200208_160251_delete_transfer migrating down by doing nothing....\n";

	}
}