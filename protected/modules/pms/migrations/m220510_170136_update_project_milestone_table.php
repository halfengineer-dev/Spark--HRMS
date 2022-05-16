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
class m220510_170136_update_project_milestone_table extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_milestone}}');
        if ($table && ! isset($table->columnNames['actual_time'])) {
            $this->addColumn('{{%pms_milestone}}', 'actual_time', $this->integer()
                ->null()
                ->after('estimated_time'));
        }
    }

    public function safeDown()
    {}
}