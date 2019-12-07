<?php
 
 


use yii\db\Migration;

class m191206_131244_tbl_hris_benefit extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_hris_benefit`;
  CREATE TABLE IF NOT EXISTS `tbl_hris_benefit` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
 `description` text COLLATE utf8_unicode_ci DEFAULT NULL,
 `terms_and_conditions` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
 `validity` int(11) NOT NULL,
 `amount` int(11) DEFAULT NULL,
 `state_id` int(11) NOT NULL DEFAULT '0',
 `type_id`  int(11) NOT NULL DEFAULT '0',
 `created_on` datetime NOT NULL,
 `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_hris_benefit_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_hris_benefit_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m191206_131244_tbl_hris_benefit migrating down by doing nothing....\n";

	}
}