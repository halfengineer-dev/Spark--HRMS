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
class m230105_120106_alter_table_tbl_app_add_logo_column extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%app}}');
        
        if (! isset($table->columns['icon'])) {
            $this->execute("ALTER TABLE `tbl_app` ADD `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL AFTER `description`");
        }
    }
    public function safeDown()
    {
        echo "m230105_120106_alter_table_tbl_app_add_logo_column migrating down by doing nothing....\n";
    }
}