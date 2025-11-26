<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
use yii\db\Migration;

/**
 * php console.php module/migrate
 */
class m251125_141139_add_pending_on_id_tbl_helpdesk_ticket extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%helpdesk_ticket}}');
        if (! isset($table->columns['pending_on_id'])) {
            $this->addColumn('{{%helpdesk_ticket}}', 'pending_on_id', 'int(11) DEFAULT NULL AFTER `assign_to_id`');
        }
    }

    public function safeDown()
    {
        echo "m251125_141139_add_pending_on_id_tbl_helpdesk_ticket migrating down by doing nothing....\n";
    }
}