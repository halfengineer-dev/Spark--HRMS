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
 * php console.php module/migrate
 */
class m211229_171241_add_tbl_employee_award_event_and_nominee extends Migration
{

    public function safeUp()
    {
        $event_table = Yii::$app->db->getTableSchema('{{%employee_award_event}}');
        $nominee_table = Yii::$app->db->getTableSchema('{{%employee_award_nominee}}');
        if (! $event_table) {
            $this->execute("CREATE TABLE `tbl_employee_award_event` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `date` date NOT NULL,
          `type_id` int(11) NOT NULL DEFAULT '0', /* Quarterly,Yearly*/
          `state_id` int(11) NOT NULL DEFAULT '0',
          `created_on` datetime NOT NULL,
          `created_by_id` int(11) NOT NULL,
         PRIMARY KEY (`id`),
        INDEX(`state_id`),
        INDEX(`created_on`),
        INDEX(`created_by_id`),
         KEY `fk_employee_award_event_created_by_id` (`created_by_id`),
         CONSTRAINT `fk_employee_award_event_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
        }
        if (! $nominee_table) {
            $this->execute("CREATE TABLE `tbl_employee_award_nominee` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `event_id` int(11) NOT NULL,
              `award_type_id` int(11) NOT NULL DEFAULT '0',
              `employee_id` int(11) NOT NULL,
              `recommended_by_id` int(11) NOT NULL,
              `attendance` int(11) DEFAULT NULL, /* overall attendance %*/
              `review_rating` int(11) DEFAULT NULL, /* goals rating */
              `overall_rating` int(11) NOT NULL DEFAULT '0', /* calculated rating (attendance + review_rating)*/
              `type_id` int(11) NOT NULL DEFAULT '0',
              `state_id` int(11) NOT NULL DEFAULT '0',
              `remark` text COLLATE utf8_unicode_ci DEFAULT NULL,
              `created_on` datetime NOT NULL,
              `created_by_id` int(11) NOT NULL,
             PRIMARY KEY (`id`),
            INDEX(`event_id`),
            INDEX(`award_type_id`),
            INDEX(`employee_id`),
            INDEX(`recommended_by_id`),
            INDEX(`state_id`),
            INDEX(`created_on`),
            INDEX(`created_by_id`),
             KEY `fk_employee_award_nominee_employee_id` (`employee_id`),
             KEY `fk_employee_award_nominee_recommended_by_id` (`recommended_by_id`),
             KEY `fk_employee_award_nominee_event_id` (`event_id`),
             KEY `fk_employee_award_nominee_award_type_id` (`award_type_id`),
             KEY `fk_employee_award_nominee_created_by_id` (`created_by_id`),
             CONSTRAINT `fk_employee_award_nominee_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
             CONSTRAINT `fk_employee_award_nominee_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`),
             CONSTRAINT `fk_employee_award_nominee_recommended_by_id` FOREIGN KEY (`recommended_by_id`) REFERENCES `tbl_employee_profile` (`id`),
             CONSTRAINT `fk_employee_award_nominee_event_id` FOREIGN KEY (`event_id`) REFERENCES `tbl_employee_award_event` (`id`),
             CONSTRAINT `fk_employee_award_nominee_award_type_id` FOREIGN KEY (`award_type_id`) REFERENCES `tbl_employee_award_type` (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;");
        }
    }

    public function safeDown()
    {
        $event_table = Yii::$app->db->getTableSchema('{{%employee_award_event}}');
        $nominee_table = Yii::$app->db->getTableSchema('{{%employee_award_nominee}}');
        if ($event_table) {
            $this->dropTable('{{%employee_award_event}}');
        }
        if ($nominee_table) {
            $this->dropTable('{{%employee_award_nominee}}');
        }
    }
}