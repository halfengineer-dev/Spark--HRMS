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
class m230727_180730_add_table_pms_template extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%pms_template}}');
        
        if (! $table) {
            
            $this->execute("
             DROP TABLE IF EXISTS `tbl_pms_template`;
            CREATE TABLE `tbl_pms_template` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
              `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
              `content` text COLLATE utf8mb4_unicode_ci,
              `type_id` int(11) NOT NULL,
              `state_id` int(11) NOT NULL,
              `created_on` datetime NOT NULL,
              `created_by_id` int(11) NOT NULL,
              PRIMARY KEY (`id`),
              INDEX(`title`),
              INDEX(`state_id`),
              INDEX(`created_on`),
              INDEX(`created_by_id`),
             KEY `fk_pms_template_created_by_id` (`created_by_id`),
             CONSTRAINT `fk_pms_template_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }
    }

    public function safeDown()
    {
        echo "m230727_180730_add_table_pms_template migrating down by doing nothing....\n";
    }
}