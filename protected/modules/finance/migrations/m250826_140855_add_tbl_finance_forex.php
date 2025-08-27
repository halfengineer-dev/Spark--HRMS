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
class m250826_140855_add_tbl_finance_forex extends Migration
{

    public function safeUp()
    {
        $this->execute("DROP TABLE IF EXISTS `tbl_finance_forex`;
CREATE TABLE `tbl_finance_forex` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int(32) NOT NULL, 
  `conversion_rate`  decimal(10,4) DEFAULT NULL,
  `deal_id` varchar(32) DEFAULT NULL,
  `converted_amount` int(32) NOT NULL, 
  `taxes` varchar(32) DEFAULT NULL,
  `currency_id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0' COMMENT 'Inactive, Active, Deleted',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`state_id`),
  INDEX(`company_id`),
  INDEX(`currency_id`),
  KEY `fk_finance_forex_created_by_id` (`created_by_id`),
  KEY `fk_finance_forex_currency_id` (`currency_id`),
  KEY `fk_finance_forex_company_id` (`company_id`),
  CONSTRAINT `fk_finance_forex_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_finance_forex_currency_id` FOREIGN KEY (`currency_id`) REFERENCES `tbl_finance_currency` (`id`),
  CONSTRAINT `fk_finance_forex_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function safeDown()
    {
        echo "m250826_140855_add_tbl_finance_forex migrating down by doing nothing....\n";
    }
}