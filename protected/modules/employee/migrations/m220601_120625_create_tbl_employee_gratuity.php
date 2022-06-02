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
class m220601_120625_create_tbl_employee_gratuity extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_gratuity}}');
        if (! $table) {
            $this->execute("CREATE TABLE IF NOT EXISTS `tbl_employee_gratuity` (
                      `id` int(11) NOT NULL AUTO_INCREMENT,
                      `amount` int(11) NOT NULL,
                      `employee_id` int(11) NOT NULL,
                      `duration` int(11) NOT NULL,
                      `state_id` int(11) NOT NULL DEFAULT '1',
                      `type_id` int(11) NOT NULL DEFAULT '0',
                      `from_date` date DEFAULT NULL,
                      `to_date` date DEFAULT NULL,
                      `paid_on` date DEFAULT NULL,
                      `transaction_no` int(11) DEFAULT NULL,
                      `created_on` datetime NOT NULL,
                      `created_by_id` int(11) NOT NULL,
                      PRIMARY KEY (`id`),
                      KEY `fk_employee_gratuity_employee_id` (`employee_id`),
                      KEY `fk_employee_gratuity_created_by_id` (`created_by_id`),
                      CONSTRAINT `fk_employee_gratuity_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
                      CONSTRAINT `fk_employee_gratuity_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }
    }

    public function safeDown()
    {
        $this->execute("");
    }
}