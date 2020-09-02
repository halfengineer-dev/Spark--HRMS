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
class m200902_160912_tbl_pms_invoice extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE tbl_pms_invoice RENAME COLUMN type_id TO transaction_type_id;
ALTER TABLE `tbl_pms_invoice` ADD `type_id` INT NULL DEFAULT '0' AFTER `paid_on`;");
                                }
                
	public function safeDown()
	{

		echo "m200902_160912_tbl_pms_invoice migrating down by doing nothing....\n";

	}
}