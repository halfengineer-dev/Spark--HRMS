<?php
 /**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
 
use yii\db\Migration;
/**
 *   php console.php module/migrate 
 */
class m210303_110335_tbl_pms_project_room extends Migration{
    public function safeUp()
	{
                                    $this->execute("DROP TABLE IF EXISTS `tbl_pms_project_room`;
CREATE TABLE IF NOT EXISTS `tbl_pms_project_room` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `project_id` int(11) NOT NULL,
  `room_id` varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state_id` int(11) NOT NULL DEFAULT '0',
  `type_id` int(11) NOT NULL DEFAULT '0',
  `created_on` datetime DEFAULT NULL,
  `created_by_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_pms_project_room_project` (`project_id`),
  KEY `fk_pms_project_room_created_by_id` (`created_by_id`),
  CONSTRAINT `fk_pms_project_room_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
  CONSTRAINT `fk_pms_project_room_project` FOREIGN KEY (`project_id`) REFERENCES `tbl_pms_project` (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
                                }
                
	public function safeDown()
	{

		echo "m210303_110335_tbl_pms_project_room migrating down by doing nothing....\n";

	}
}