<?php
 
 


use yii\db\Migration;

class m200215_110218_tbl_feed extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_feed` ADD `user_ip` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL AFTER `model_id`;");
                                }
                
	public function safeDown()
	{

		echo "m200215_110218_tbl_feed migrating down by doing nothing....\n";

	}
}