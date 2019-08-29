<?php
 
 


use yii\db\Migration;

class m190823_190802_tbl_finance_cheque extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_finance_cheque`;
CREATE TABLE IF NOT EXISTS `tbl_finance_cheque` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `issued_to` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `amount` int(32) NOT NULL,
  `is_payee` int(11) NOT NULL DEFAULT '0',
  `image_file` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `expense_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `content` text COLLATE utf8_unicode_ci,
  `check_no` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `company_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `date` (`date`),
  KEY `fk_finance_cheque_expense_id` (`expense_id`),
  KEY `fk_finance_cheque_created_by_id` (`created_by_id`),
  KEY `fk_finance_cheque_company_id` (`company_id`),
  CONSTRAINT `fk_finance_cheque_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`),
  CONSTRAINT `fk_finance_cheque_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_finance_cheque_expense_id` FOREIGN KEY (`expense_id`) REFERENCES `tbl_finance_expense` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m190823_190802_tbl_finance_cheque migrating down by doing nothing....\n";

	}
}