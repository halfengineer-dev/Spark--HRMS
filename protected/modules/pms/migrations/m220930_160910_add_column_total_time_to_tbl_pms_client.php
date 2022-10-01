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
class m220930_160910_add_column_total_time_to_tbl_pms_client extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_client}}');
        if (! isset($table->columns['total_time'])) {
            $this->addColumn('{{%pms_client}}', 'total_time', $this->string()
                ->defaultValue(null)
                ->after('country'));
        }
    }

    public function safeDown()
    {
        echo "m220930_160910_add_column_total_time_to_tbl_pms_client migrating down by doing nothing....\n";
    }
}