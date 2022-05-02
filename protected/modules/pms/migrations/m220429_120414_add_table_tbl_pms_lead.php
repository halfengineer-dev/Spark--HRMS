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
class m220429_120414_add_table_tbl_pms_lead extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_lead}}');
        if (! isset($table)) {
            $this->execute("DROP TABLE IF EXISTS `tbl_pms_lead`;
            CREATE TABLE IF NOT EXISTS `tbl_pms_lead` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `title` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
              `description` text COLLATE utf8mb4_unicode_ci,
              `type_id` int(11) NOT NULL DEFAULT '0',
              `state_id` int(11) NOT NULL DEFAULT '0',
              `client_id` int(11) NOT NULL,
              `company_id` int(11) NOT NULL,
              `created_on` datetime DEFAULT NULL,
              `created_by_id` int(11) NOT NULL,
              PRIMARY KEY (`id`),
              KEY `fk_pms_lead_created_by_id` (`created_by_id`),
              CONSTRAINT `fk_pms_lead_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
              KEY `fk_pms_lead_client_id` (`client_id`),
              CONSTRAINT `fk_pms_lead_client_id` FOREIGN KEY (`client_id`) REFERENCES `tbl_pms_client` (`id`),
              KEY `fk_pms_lead_company_id` (`company_id`),
              CONSTRAINT `fk_pms_lead_company_id` FOREIGN KEY (`company_id`) REFERENCES `tbl_company` (`id`)
            ) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }

        /*
         * Add client_id in meeting table
         */
        $table_meeting = Yii::$app->db->schema->getTableSchema('{{%pms_meeting}}');
        if (! isset($table_meeting->columns['client_id'])) {
            $this->addColumn('{{%pms_meeting}}', 'client_id', $this->integer()
                ->defaultValue(Null)
                ->after('priority_id'));

            $this->addForeignKey('fk_pms_meeting_client_id', '{{%pms_meeting}}', 'client_id', '{{%pms_client}}', 'id', 'RESTRICT', 'RESTRICT');
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_lead}}');

        if (isset($table)) {
            $this->dropTable('{{%pms_lead}}');
        }

        $table_meeting = Yii::$app->db->schema->getTableSchema('{{%pms_meeting}}');
        if (isset($table_meeting->columns['client_id'])) {
            $this->dropColumn('{{%pms_meeting}}', 'client_id');
        }
    }
}