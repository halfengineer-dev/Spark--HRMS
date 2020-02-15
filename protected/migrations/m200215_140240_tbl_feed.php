<?php
use yii\db\Migration;

class m200215_140240_tbl_feed extends Migration
{

    public function safeUp()
    {
        $this->execute("
ALTER TABLE `tbl_feed` ADD `user_ip` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL AFTER `model_id`;
ALTER TABLE `tbl_feed` ADD `user_agent` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NULL DEFAULT NULL AFTER `user_ip`;");
    }

    public function safeDown()
    {
        echo "m200215_140240_tbl_feed migrating down by doing nothing....\n";
    }
}