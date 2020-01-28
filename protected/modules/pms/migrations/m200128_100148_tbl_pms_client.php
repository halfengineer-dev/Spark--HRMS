<?php
 
 


use yii\db\Migration;

class m200128_100148_tbl_pms_client extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_pms_client` ADD `total_paid` INT(11) NULL DEFAULT NULL AFTER `email`;");
                                }
                
	public function safeDown()
	{

		echo "m200128_100148_tbl_pms_client migrating down by doing nothing....\n";

	}
}