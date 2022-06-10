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
class m220610_102114_add_column_roaster_id_to_tbl_attendance_record extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%attendance_record}}');
        if (! isset($table->columns['roaster_id'])) {
            $this->addColumn('{{%attendance_record}}', 'roaster_id', $this->integer()
                ->defaultValue(null)
                ->after('actual_time'));
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%attendance_record}}');
        if (isset($table->columns['roaster_id'])) {
            $this->dropColumn('{{%attendance_record}}', 'roaster_id');
        }
    }
}
