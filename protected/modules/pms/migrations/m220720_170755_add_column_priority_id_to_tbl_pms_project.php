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
class m220720_170755_add_column_priority_id_to_tbl_pms_project extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_project}}');
        if (! isset($table->columns['priority_id'])) {
            $this->addColumn('{{%pms_project}}', 'priority_id', $this->integer()
                ->defaultValue(1)
                ->after('is_archived'));
        }
    }

    public function safeDown()
    {
        echo "m220720_170755_add_column_priority_id_to_tbl_pms_project migrating down by doing nothing....\n";
    }
}