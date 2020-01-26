<?php
 
 


use yii\db\Migration;

class m200125_140149_tbl_hris_claim extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_hris_claim` ADD `date` DATE NULL DEFAULT NULL AFTER `benefit_id`;");
                                }
                
	public function safeDown()
	{

		echo "m200125_140149_tbl_hris_claim migrating down by doing nothing....\n";

	}
}