<?php
 
 


use yii\db\Migration;

class m190823_180858_tbl_attendance_machine extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_attendance_machine`;
CREATE TABLE IF NOT EXISTS `tbl_attendance_machine` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `gate_no` int(11) NOT NULL DEFAULT '0',
  `company_id` int(11) NOT NULL,
  `ip_address` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `message` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `unique_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  INDEX(`title`),
  INDEX(`gate_no`),
  INDEX(`unique_id`),
  INDEX(`created_by_id`),
  KEY `fk_attendance_machine_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_attendance_machine_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m190823_180858_tbl_attendance_machine migrating down by doing nothing....\n";

	}
}