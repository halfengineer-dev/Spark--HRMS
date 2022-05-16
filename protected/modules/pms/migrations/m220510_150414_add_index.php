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
class m220510_150414_add_index extends Migration
{

    public function safeUp()
    {
        $this->execute("
ALTER TABLE `tbl_pms_task` ADD INDEX(`milestone_id`);
ALTER TABLE `tbl_pms_task` ADD INDEX(`test_request_id`);
");
    }

    public function safeDown()
    {}
}