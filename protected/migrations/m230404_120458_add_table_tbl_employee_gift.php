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
class m230404_120458_add_table_tbl_employee_gift extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_gift_type}}');

        if (! $table) {

            $this->execute("
                DROP TABLE IF EXISTS `tbl_employee_gift_type`;
                CREATE TABLE IF NOT EXISTS `tbl_employee_gift_type` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
                  `description` text COLLATE utf8mb4_unicode_ci,
                  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                  `type_id` int(11) NOT NULL DEFAULT '0',
                  `state_id` int(11) NOT NULL DEFAULT '0',
                  `created_on` datetime NOT NULL,
                  `created_by_id` int(11) NOT NULL,
                  PRIMARY KEY (`id`),
                  KEY `title` (`title`),
                  KEY `fk_employee_gift_type_created_by_id` (`created_by_id`),
                  CONSTRAINT `fk_employee_gift_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }

        $table1 = Yii::$app->db->getTableSchema('{{%employee_gift}}');

        if (! $table1) {

            $this->execute("
                DROP TABLE IF EXISTS `tbl_employee_gift`;
                CREATE TABLE IF NOT EXISTS `tbl_employee_gift` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
                  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
                  `employee_id` int(11) NOT NULL,
                  `date` date DEFAULT NULL,
                  `type_id` int(11) NOT NULL DEFAULT '0',
                  `state_id` int(11) NOT NULL DEFAULT '0',
                  `created_on` datetime NOT NULL,
                  `created_by_id` int(11) NOT NULL,
                  PRIMARY KEY (`id`),
                  INDEX(`title`),
                  INDEX(`state_id`),
                  KEY `fk_employee_gift_employee_id` (`employee_id`),
                  KEY `fk_employee_gift_created_by_id` (`created_by_id`),
                  KEY `fk_employee_gift_type_id` (`type_id`),
                  CONSTRAINT `fk_employee_gift_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
                  CONSTRAINT `fk_employee_gift_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`),
                  CONSTRAINT `fk_employee_gift_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_employee_gift_type` (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }
    }

    public function safeDown()
    {
        echo "m230404_120458_add_table_tbl_employee_gift migrating down by doing nothing....\n";
    }
}