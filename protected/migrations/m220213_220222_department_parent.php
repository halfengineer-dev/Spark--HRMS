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
class m220213_220222_department_parent extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_department` ADD `parent_id` INT DEFAULT NULL AFTER `manager_id`;");
                                }
                
	public function safeDown()
	{

		echo "m220213_220222_department_parent migrating down by doing nothing....\n";

	}
}