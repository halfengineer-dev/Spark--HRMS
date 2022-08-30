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
class m220830_170831_add_column_start_time_to_tbl_pms_meeting extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_meeting}}');
        if (! isset($table->columns['end_date'])) {
            $this->addColumn('{{%pms_meeting}}', 'end_date', $this->dateTime()
                ->defaultValue(null)
                ->after('client_id'));
        }
        if (! isset($table->columns['start_date'])) {
            $this->addColumn('{{%pms_meeting}}', 'start_date', $this->dateTime()
                ->defaultValue(null)
                ->after('client_id'));
        }
    }

    public function safeDown()
    {
        echo "m220830_170831_add_column_start_time_to_tbl_pms_meeting migrating down by doing nothing....\n";
    }
}