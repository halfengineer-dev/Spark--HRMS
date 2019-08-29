<?php
 
 


use yii\db\Migration;

class m190823_190805_tbl_finance_vendor_type extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_finance_vendor_type`;
CREATE TABLE IF NOT EXISTS `tbl_finance_vendor_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  KEY `fk_finance_vendor_type_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_finance_vendor_type_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m190823_190805_tbl_finance_vendor_type migrating down by doing nothing....\n";

	}
}