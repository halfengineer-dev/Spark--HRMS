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
class m200515_220508_vendor_add_on extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_finance_vendor` ADD `bank_account` VARCHAR(32) NULL AFTER `description`, ADD `bank_ifsc` VARCHAR(16) NULL AFTER `bank_account`, ADD `bank_name` VARCHAR(32) NULL AFTER `bank_ifsc`;");
                                }
                
	public function safeDown()
	{

		echo "m200515_220508_vendor_add_on migrating down by doing nothing....\n";

	}
}