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
 *   php console.php module/migrate 
 */
class m250107_090101_add_release_time_tbl_pms_release_sheet_item extends Migration{
    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%pms_release_sheet_item}}');
        if (! isset($table->columns['release_time'])) {
            $this->execute("ALTER TABLE `tbl_pms_release_sheet_item` ADD COLUMN `release_time` TIME  DEFAULT NULL AFTER `release_date`;");
        }
    }
                
    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%pms_release_sheet_item}}');
        if (! isset($table->columns['release_time'])) {
            $this->dropColumn('{{%pms_release_sheet_item}}', 'release_time');
        }
    }
}