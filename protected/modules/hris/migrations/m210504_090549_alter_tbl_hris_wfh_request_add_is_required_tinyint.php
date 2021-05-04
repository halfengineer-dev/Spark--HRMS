<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
use yii\db\Migration;

/**
 * php console.php module/migrate
 */
class m210504_090549_alter_tbl_hris_wfh_request_add_is_required_tinyint extends Migration
{

    public function safeUp()
    {
        $this->execute("ALTER TABLE `tbl_hris_wfh_request` ADD `is_required` tinyint(1) NOT NULL DEFAULT '1' AFTER `type_id`;");
    }

    public function safeDown()
    {
        echo "m210504_090549_alter_tbl_hris_wfh_request_add_is_required_tinyint migrating down by doing nothing....\n";
    }
}