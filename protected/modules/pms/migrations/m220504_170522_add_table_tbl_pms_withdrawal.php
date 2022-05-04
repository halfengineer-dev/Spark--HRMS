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
class m220504_170522_add_table_tbl_pms_withdrawal extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_withdrawal}}');
        if (! isset($table)) {
            $this->execute("DROP TABLE IF EXISTS `tbl_pms_withdrawal`;
            CREATE TABLE IF NOT EXISTS `tbl_pms_withdrawal` (
              `id` int NOT NULL AUTO_INCREMENT,
              `amount` int(11) NOT NULL,
              `currency_type_id` int(11) NOT NULL DEFAULT '1',
              `transaction` varchar(32) DEFAULT NULL,
              `company_id` int(11) NOT NULL,
              `detail` text COLLATE utf8mb4_unicode_ci,
              `converted_on` datetime DEFAULT NULL,
              `type_id` int(11) NOT NULL DEFAULT '0',
              `state_id` int(11) NOT NULL DEFAULT '0',
              `created_on` datetime NOT NULL,
              `created_by_id` int(11) NOT NULL,
              PRIMARY KEY (`id`),
              KEY `fk_pms_withdrawal_created_by_id` (`created_by_id`),
              CONSTRAINT `fk_pms_withdrawal_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
              KEY `fk_pms_withdrawal_company_id` (`company_id`),
              CONSTRAINT `fk_pms_withdrawal_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`)
            ) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
            
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_withdrawal}}');

        if (isset($table)) {
            $this->dropTable('{{%pms_withdrawal}}');
        }
    }
}