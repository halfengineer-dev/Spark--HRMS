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
class m230421_100431_dropTable_tbl_helpdesk_permission extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%helpdesk_permission}}');
        if (isset($table)) {
            $this->execute("DROP TABLE `tbl_helpdesk_permission`");
        }

        $table_ticket = Yii::$app->db->schema->getTableSchema('{{%helpdesk_ticket}}');
        if (! isset($table_ticket->columns['rating'])) {
            $this->execute("ALTER TABLE `tbl_helpdesk_ticket` ADD `rating` int(11) DEFAULT NULL AFTER `actual_time`");
        }
    }

    public function safeDown()
    {
        echo "m230421_100431_dropTable_tbl_helpdesk_permission migrating down by doing nothing....\n";
    }
}