<?php
 
 


use yii\db\Migration;

class m191030_181005_added_release_date_column extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_pms_release_sheet_item` ADD `release_date` DATE AFTER `release_sheet_id`;");
                                }
                
	public function safeDown()
	{

		echo "m191030_181005_added_release_date_column migrating down by doing nothing....\n";

	}
}