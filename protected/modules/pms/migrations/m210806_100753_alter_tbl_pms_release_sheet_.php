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
class m210806_100753_alter_tbl_pms_release_sheet_ extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_release_sheet_item}}');
        if (! isset($table->columns['client_date'])) {
            $this->execute("ALTER TABLE `tbl_pms_release_sheet_item` ADD `client_date` date DEFAULT null AFTER `release_date`;");
        }
        if (! isset($table->columns['description'])) {
            $this->execute("ALTER TABLE `tbl_pms_release_sheet_item` ADD `description` TEXT NULL AFTER `id`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_release_sheet_item}}');
        if (isset($table->columns['client_date'])) {
            $this->dropColumn('{{%pms_release_sheet_item}}', 'client_date');
        }
        if (isset($table->columns['description'])) {
            $this->dropColumn('{{%pms_release_sheet_item}}', 'description');
        }
    }
}