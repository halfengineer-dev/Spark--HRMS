<?php
 
 


use yii\db\Migration;

class m191106_101103_release_fix extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_pms_release_sheet_item` DROP FOREIGN KEY `fk_release_sheet_item_release_sheet_id`;
ALTER TABLE `tbl_pms_release_sheet_item` DROP `release_sheet_id`;
TRUNCATE tbl_pms_release_sheet;
DROP TABLE tbl_pms_release_sheet;");
                                }
                
	public function safeDown()
	{

		echo "m191106_101103_release_fix migrating down by doing nothing....\n";

	}
}