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
class m230613_140610_alter_table_tbl_attendance_access_card_add_issue_card extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%attendance_access_card}}');

        if (! isset($table->columns['issue_card'])) {
            $this->execute("ALTER TABLE `tbl_attendance_access_card` ADD `issue_card` int(11) NOT NULL DEFAULT '0' AFTER `issue_date`");
        }
    }

    public function safeDown()
    {
        echo "m230613_140610_alter_table_tbl_attendance_access_card_add_issue_card migrating down by doing nothing....\n";
    }
}