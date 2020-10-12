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
class m201012_111042_tbl_employee_vehicle extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_employee_vehicle` ADD `company_id` INT(11) NOT NULL AFTER `type_id`;");
                                }
                
	public function safeDown()
	{

		echo "m201012_111042_tbl_employee_vehicle migrating down by doing nothing....\n";

	}
}