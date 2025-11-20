<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
use yii\db\Migration;

/**
 * php console.php module/migrate
 */
class m251120_141145_tbl_company_group_health_policy extends Migration
{

    public function safeUp()
    {
        $this->execute("DROP TABLE IF EXISTS `tbl_company_group_health_policy`;
CREATE TABLE IF NOT EXISTS `tbl_company_group_health_policy` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `policy_number` VARCHAR(255) NOT NULL,
  `start_date` DATE NOT NULL,
  `end_date` DATE NOT NULL,
  `description` TEXT DEFAULT NULL,
  `product_name` VARCHAR(255) DEFAULT NULL,
  `total_lives` INT DEFAULT NULL,
  `sum_insured` DECIMAL(15,2) DEFAULT NULL,
  `basic_premium` DECIMAL(15,2) DEFAULT NULL,
  `stamp_duty` DECIMAL(10,2) DEFAULT NULL,
  `total_premium` DECIMAL(15,2) DEFAULT NULL,
  `agency_broker_code` VARCHAR(255) DEFAULT NULL,
  `agency_broker_name` VARCHAR(255) DEFAULT NULL,
  `agent_mobile` VARCHAR(32) DEFAULT NULL,
  `agent_email` VARCHAR(255) DEFAULT NULL,
  `company_id` INT(11) NOT NULL,
  `type_id` INT(11) NOT NULL DEFAULT 0,
  `state_id` INT(11) NOT NULL DEFAULT 0,
  `created_by_id` INT(11) NOT NULL,
  `created_on` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_on` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
    KEY `fk_company_group_health_policy_company_id` (`company_id`),
  KEY `fk_company_group_health_policy_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_company_group_health_policy_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_company_group_health_policy_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function safeDown()
    {
        echo "m251120_141145_tbl_company_group_health_policy migrating down by doing nothing....\n";
    }
}