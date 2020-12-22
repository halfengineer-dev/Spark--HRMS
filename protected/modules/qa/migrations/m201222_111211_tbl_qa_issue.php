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
class m201222_111211_tbl_qa_issue extends Migration
{

    public function safeUp()
    {
        $this->execute("ALTER TABLE `tbl_qa_issue` CHANGE `steps_to_reproduce` `steps_to_reproduce` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL;");
    }

    public function safeDown()
    {
        echo "m201222_111211_tbl_qa_issue migrating down by doing nothing....\n";
    }
}