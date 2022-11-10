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
class m221110_181123_add_table_tbl_app extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%app}}');
        if (! isset($table)) {
            $this->execute("
             DROP TABLE IF EXISTS `tbl_app`;
             CREATE TABLE IF NOT EXISTS `tbl_app` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
              `url` varchar(512) COLLATE utf8mb4_unicode_ci NOT NULL,
              `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
              `state_id` int(11) NOT NULL,
              `type_id` int(11) DEFAULT '0',
              `created_on` datetime NOT NULL,
              `updated_on` datetime DEFAULT NULL,
              `created_by_id` int(11) DEFAULT NULL,
              PRIMARY KEY (`id`),
              INDEX(`title`),
              INDEX(`state_id`),
              INDEX(`created_on`)
            ) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
         ");
        }
    }

    public function safeDown()
    {
        echo "m221110_181123_add_table_tbl_app migrating down by doing nothing....\n";
    }
}