<?php
 
 


use yii\db\Migration;

class m191015_161027_tbl_company_identity_alter extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_company_identity` ADD `content` TEXT CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL AFTER `website`;");
                                }
                
	public function safeDown()
	{

		echo "m191015_161027_tbl_company_identity_alter migrating down by doing nothing....\n";

	}
}