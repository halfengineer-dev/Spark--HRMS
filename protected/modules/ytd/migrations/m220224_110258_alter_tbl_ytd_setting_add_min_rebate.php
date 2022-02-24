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
class m220224_110258_alter_tbl_ytd_setting_add_min_rebate extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%ytd_setting}}');
        if (! isset($table->columns['min_rebate'])) {
            $this->execute('ALTER TABLE `tbl_ytd_setting`  ADD `min_rebate` varchar(16) NOT NULL DEFAULT 0 AFTER `ses_charge`');
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%ytd_setting}}');
        if (isset($table->columns['min_rebate'])) {
            $this->dropColumn('min_rebate', 'tbl_ytd_setting');
        }
    }
}