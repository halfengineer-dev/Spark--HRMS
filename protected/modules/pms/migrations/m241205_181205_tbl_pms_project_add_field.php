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
class m241205_181205_tbl_pms_project_add_field extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%pms_project}}');
        if (! isset($table->columns['track_budget'])) {
            $this->addColumn('{{%pms_project}}', 'track_budget', $this->smallInteger()
                ->defaultValue(1)
                ->after('time_tracker_required'));
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%pms_project}}');
        if (isset($table->columns['track_budget'])) {
            $this->dropColumn('{{%pms_project}}', 'track_budget');
        }
    }
}