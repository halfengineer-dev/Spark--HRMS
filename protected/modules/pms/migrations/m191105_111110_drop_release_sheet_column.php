<?php
 
 


use yii\db\Migration;

class m191105_111110_drop_release_sheet_column extends Migration{
    public function safeUp()
	{
                                    $this->execute("
                                    	ALTER TABLE `tbl_pms_release_sheet_item` DROP FOREIGN KEY `fk_release_sheet_item_release_sheet_id`;
 ALTER TABLE `tbl_pms_release_sheet_item` DROP `release_sheet_id`;");
                                }
                
	public function safeDown()
	{

		echo "m191105_111110_drop_release_sheet_column migrating down by doing nothing....\n";

	}
}