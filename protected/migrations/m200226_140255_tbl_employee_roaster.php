<?php
 
 


use yii\db\Migration;

class m200226_140255_tbl_employee_roaster extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_employee_roaster`;
CREATE TABLE IF NOT EXISTS `tbl_employee_roaster` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `lunch_start_time` time NOT NULL,
  `lunch_end_time`time NOT NULL,
  `end_time`time NOT NULL,
  `working_in_night_shift` tinyint(1) DEFAULT '0',
  `time_tracking_required` int(11) NOT NULL DEFAULT '1',
  `working_hours`time NOT NULL,
  `leaves_allowed` int(11) DEFAULT NULL,
  `no_saturday_working` int(11) DEFAULT '0',
  `is_on_site` tinyint(1) DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime NOT NULL,
  `manager_id` int(11) NOT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_employee_roaster_user` (`user_id`),
  KEY `fk_employee_roaster_manager` (`manager_id`),
  KEY `fk_employee_roaster_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_employee_roaster_user` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`id`),
    CONSTRAINT `fk_employee_roaster_manager` FOREIGN KEY (`manager_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_employee_roaster_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m200226_140255_tbl_employee_roaster migrating down by doing nothing....\n";

	}
}