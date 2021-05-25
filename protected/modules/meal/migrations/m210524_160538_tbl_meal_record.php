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
 *   php console.php module/migrate 
 */
class m210524_160538_tbl_meal_record extends Migration{
    public function safeUp()
    {
                                    $this->execute("ALTER TABLE `tbl_meal_record` ADD `employees_present` int(11) DEFAULT NULL AFTER `day`;
ALTER TABLE `tbl_meal_record` ADD `consumed` int(11) DEFAULT NULL AFTER `employees_present`;");
                                }
                
    public function safeDown()
    {

        echo "m210524_160538_tbl_meal_record migrating down by doing nothing....\n";

    }
}
