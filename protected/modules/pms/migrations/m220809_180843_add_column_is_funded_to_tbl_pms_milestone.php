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
class m220809_180843_add_column_is_funded_to_tbl_pms_milestone extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_milestone}}');
        if (! isset($table->columns['is_funded'])) {
            $this->addColumn('{{%pms_milestone}}', 'is_funded', $this->tinyInteger(1)
                ->defaultValue(0)
                ->after('is_extended'));
        }
    }

    public function safeDown()
    {
        echo "m220809_180843_add_column_is_funded_to_tbl_pms_milestone migrating down by doing nothing....\n";
    }
}