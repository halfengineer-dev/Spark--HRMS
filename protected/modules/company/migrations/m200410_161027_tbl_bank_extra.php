<?php
use yii\db\Migration;

class m200410_161027_tbl_bank_extra extends Migration
{

    public function safeUp()
    {
        $this->execute("ALTER TABLE `tbl_company_bank` ADD `bank_key` VARCHAR(32) NULL DEFAULT NULL AFTER `ifsc_code`; 
        ALTER TABLE `tbl_company_bank` CHANGE `branch` `bank_name`  VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL; ");
    }

    public function safeDown()
    {
        echo "m200410_161027_tbl_bank_extra migrating down by doing nothing....\n";
    }
}