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
class m210503_140544_rename_tbl_asset_wfh_request_to_tbl_hris_wfh_request extends Migration
{

    public function safeUp()
    {
        $this->renameTable('tbl_asset_wfh_request', 'tbl_hris_wfh_request');
    }

    public function safeDown()
    {
        echo "m210503_140544_rename_tbl_asset_wfh_request_to_tbl_hris_wfh_request migrating down by doing nothing....\n";
    }
}