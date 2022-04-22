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
class m220421_140443_add_column_registration_no_to_tbl_pms_client extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%pms_client}}');
        if ($table) {
            if (! isset($table->columns['registration_no'])) {
                $this->execute("ALTER TABLE {{%pms_client}} ADD `registration_no` VARCHAR(64) NULL DEFAULT NULL AFTER `country`, 
                        ADD `tax_no` VARCHAR(64) NULL DEFAULT NULL AFTER `registration_no`;");
            }
        }
    }

    public function safeDown()
    {}
}
