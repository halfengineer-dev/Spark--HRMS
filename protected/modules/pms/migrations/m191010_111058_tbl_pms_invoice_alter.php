<?php
 
 


use yii\db\Migration;

class m191010_111058_tbl_pms_invoice_alter extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_pms_invoice` ADD `transaction` varchar(255) DEFAULT NULL AFTER `paid_on`;");
                                }
                
	public function safeDown()
	{

		echo "m191010_111058_tbl_pms_invoice_alter migrating down by doing nothing....\n";

	}
}