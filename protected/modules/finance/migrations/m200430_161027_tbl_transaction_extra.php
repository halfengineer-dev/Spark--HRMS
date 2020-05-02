<?php
use yii\db\Migration;

class m200430_161027_tbl_transaction_extra extends Migration
{

    public function safeUp()
    {
        $this->execute("
DROP TABLE IF EXISTS `tbl_finance_transaction`;
CREATE TABLE IF NOT EXISTS `tbl_finance_transaction` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `account` varchar(32) DEFAULT NULL,
  `ifsc` varchar(32) DEFAULT NULL,
  `mobile` varchar(32) DEFAULT NULL,
  `model_id` int(11) NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `currency_id` int(11) NOT NULL, 
  `remarks` varchar(255) NOT NULL,
  `response` TEXT NULL DEFAULT NULL,
  `transaction` varchar(255) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `completed_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_finance_transaction_create_user` (`created_by_id`),
  CONSTRAINT `fk_finance_transaction_create_user` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

");
    }

    public function safeDown()
    {
        echo "m200430_161027_tbl_transaction_extra migrating down by doing nothing....\n";
    }
}