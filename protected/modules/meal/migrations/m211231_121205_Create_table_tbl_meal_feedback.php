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
class m211231_121205_Create_table_tbl_meal_feedback extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%meal_feedback}}');
        if (! isset($table)) {
            $this->execute("
                 CREATE TABLE `tbl_meal_feedback` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `record_id` int(11) NOT NULL,
                  `main_course` int(11) NOT NULL DEFAULT '0',
                  `breads` int(11) NOT NULL DEFAULT '0',
                  `dessert`  int(11) NOT NULL DEFAULT '0',
                  `availability`  int(11) NOT NULL DEFAULT '0',
                  `overall`  int(11) NOT NULL DEFAULT '0',
                  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                  `type_id` int(11) NOT NULL DEFAULT '0',
                  `state_id` int(11) NOT NULL DEFAULT '0',
                  `created_on` datetime NOT NULL,
                  `created_by_id` int(11) DEFAULT NULL,
                  PRIMARY KEY (`id`),
                  INDEX(`state_id`),
                  INDEX(`created_on`),
                  KEY `fk_meal_feedback_record_id` (`record_id`),
                  KEY `fk_meal_feedback_created_by` (`created_by_id`),
                  CONSTRAINT `fk_meal_feedback_record_id` FOREIGN KEY (`record_id`) REFERENCES `tbl_meal_record` (`id`),
                  CONSTRAINT `fk_meal_feedback_created_by` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
                ");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%meal_feedback}}');
        if (isset($table)) {
            $this->dropTable("tbl_meal_feedback");
        }
    }
}