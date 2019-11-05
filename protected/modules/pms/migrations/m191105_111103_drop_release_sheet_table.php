<?php
 
 


use yii\db\Migration;

class m191105_111103_drop_release_sheet_table extends Migration{
    public function safeUp()
	{
                                    $this->execute("TRUNCATE tbl_pms_release_sheet;
DROP TABLE tbl_pms_release_sheet;");
                                }
                
	public function safeDown()
	{

		echo "m191105_111103_drop_release_sheet_table migrating down by doing nothing....\n";

	}
}