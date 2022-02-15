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
class m220211_180233_add_tbl_employee_bonus extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_bonus}}');
        if (! $table) {
            $this->execute("
            CREATE TABLE IF NOT EXISTS `tbl_employee_bonus` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
              `ob_amount` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
              `pb_amount` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
              `total_bonus_amount` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
              `paid_bonus_amount` varchar(128) COLLATE utf8_unicode_ci DEFAULT '0',
              `install_amount` varchar(128) COLLATE utf8_unicode_ci DEFAULT '0',
              `state_id` int(11) NOT NULL DEFAULT '0',
              `type_id` int(11) NOT NULL DEFAULT '0',
              `employee_id` int(11) NOT NULL,
              `created_on` datetime NOT NULL,
              `created_by_id` int(11) NOT NULL,
              PRIMARY KEY (`id`),
              KEY `fk_employee_bonus_employee_id` (`employee_id`),
              KEY `fk_employee_bonus_created_by_id` (`created_by_id`),
              CONSTRAINT `fk_employee_bonus_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
              CONSTRAINT `fk_employee_bonus_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_bonus}}');
        if ($table) {
            $this->dropTable('{{%employee_bonus}}');
        }
    }
}