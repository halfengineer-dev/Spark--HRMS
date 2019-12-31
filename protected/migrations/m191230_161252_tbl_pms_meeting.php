<?php
 
 


use yii\db\Migration;

class m191230_161252_tbl_pms_meeting extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_pms_meeting`;
CREATE TABLE IF NOT EXISTS `tbl_pms_meeting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `project_id` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `room_id` int(11) NOT NULL,
  `priority_id` int(11) NOT NULL DEFAULT '0',
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_meeting_project` (`project_id`),
  KEY `fk_pms_meeting_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_meeting_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_meeting_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m191230_161252_tbl_pms_meeting migrating down by doing nothing....\n";

	}
}