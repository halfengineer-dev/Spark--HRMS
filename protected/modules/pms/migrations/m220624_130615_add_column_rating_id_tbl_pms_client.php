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
class m220624_130615_add_column_rating_id_tbl_pms_client extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_client}}');
        if (! isset($table->columns['rating_id'])) {
            $this->addColumn('{{%pms_client}}', 'rating_id', $this->integer()
                ->null()
                ->after('company_registration_show'));
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%pms_client}}');
        if (isset($table->columns['rating_id'])) {
            $this->dropColumn('{{%pms_client}}', 'rating_id');
        }
    }
}