<?php
 
 


use yii\db\Migration;

class m190823_190805_tbl_finance_vendor extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_finance_vendor`;
CREATE TABLE `tbl_finance_vendor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `full_name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `contact_no` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`full_name`),
  INDEX(`state_id`),
  INDEX(`email`),
  INDEX(`created_by_id`),
  KEY `fk_finance_vendor_type_id` (`type_id`),
  KEY `fk_finance_vendor_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_finance_vendor_type_id` FOREIGN KEY (`type_id`) REFERENCES `tbl_finance_vendor_type` (`id`),
  CONSTRAINT `fk_finance_vendor_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m190823_190805_tbl_finance_vendor migrating down by doing nothing....\n";

	}
}