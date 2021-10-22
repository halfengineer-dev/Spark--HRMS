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
class m211022_161023_alter_tbl_attendance_event_add_indexing extends Migration
{

    public function safeUp()
    {
        $this->createIndex('machine_event_id', 'tbl_attendance_event', 'machine_event_id');
    }

    public function safeDown()
    {
        $this->dropIndex('machine_event_id', 'tbl_attendance_event');
    }
}