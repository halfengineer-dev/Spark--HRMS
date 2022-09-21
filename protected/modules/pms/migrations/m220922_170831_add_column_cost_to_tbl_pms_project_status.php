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
class m220922_170831_add_column_cost_to_tbl_pms_project_status extends Migration
{

    public function safeUp()
    {
        Yii::$app->db->exec("ALTER TABLE `tbl_pms_project_status` CHANGE `rate` `rate` INT NULL DEFAULT '0'");
    }

    public function safeDown()
    {
        echo "m220922_170831_add_column_cost_to_tbl_pms_project_status migrating down by doing nothing....\n";
    }
}