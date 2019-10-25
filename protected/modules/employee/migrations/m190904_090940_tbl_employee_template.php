<?php
 
 


use yii\db\Migration;

class m190904_090940_tbl_employee_template extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_employee_template`;
CREATE TABLE `tbl_employee_template` (
`id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci,
  `company_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL,
  `state_id` int(11) NOT NULL,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
 PRIMARY KEY (`id`),
INDEX(`title`),
INDEX(`company_id`),
INDEX(`state_id`),
INDEX(`created_on`),
INDEX(`created_by_id`),
 KEY `fk_employee_template_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_employee_template_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m190904_090940_tbl_employee_template migrating down by doing nothing....\n";

	}
}