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
class m220202_170220_alter_tbl_employee_health_card_add_relation extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_health_card}}');
        if (! isset($table->columns['relation'])) {
            $this->execute("ALTER TABLE `tbl_employee_health_card` ADD `relation` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `expiring_on`;");
        }
        if (! isset($table->columns['insured_name'])) {
            $this->execute("ALTER TABLE `tbl_employee_health_card` ADD `insured_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL AFTER `relation`;");
        }
        if (! isset($table->columns['description'])) {
            $this->execute("ALTER TABLE `tbl_employee_health_card` ADD `description` text COLLATE utf8_unicode_ci DEFAULT NULL AFTER `insured_name`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%employee_health_card}}');
        if (isset($table->columns['relation'])) {
            $this->dropColumn('tbl_employee_health_card', 'relation');
        }
        if (isset($table->columns['insured_name'])) {
            $this->dropColumn('tbl_employee_health_card', 'insured_name');
        }
        if (isset($table->columns['description'])) {
            $this->dropColumn('tbl_employee_health_card', 'description');
        }
    }
}