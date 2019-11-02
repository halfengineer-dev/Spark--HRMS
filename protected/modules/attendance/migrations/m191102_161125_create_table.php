<?php
 
 


use yii\db\Migration;

class m191102_161125_create_table extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_attendance_record`;
CREATE TABLE IF NOT EXISTS `tbl_attendance_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `day` date DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `in_time` int(11) DEFAULT NULL ,
  `out_time` int(11) DEFAULT NULL ,
  `total_time` int(11) DEFAULT NULL ,
  `is_verified` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_attendance_record_user` (`user_id`),
  KEY `fk_attendance_record_created_by` (`created_by_id`),
  CONSTRAINT `fk_attendance_record_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_attendance_record_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m191102_161125_create_table migrating down by doing nothing....\n";

	}
}