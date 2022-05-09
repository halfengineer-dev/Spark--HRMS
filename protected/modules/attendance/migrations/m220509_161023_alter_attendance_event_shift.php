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
class m220509_161023_alter_attendance_event_shift extends Migration
{

    public function safeUp()
    {
        $this->renameColumn('{{%attendance_record}}', 'is_night_shift', 'shift_type_id');
        $this->alterColumn('{{%attendance_record}}', 'shift_type_id', $this->integer()
            ->notNull()
            ->defaultValue(0));
    }

    public function safeDown()
    {}
}