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
class m200504_110512_bank_summary_content extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_finance_bank_summary` ADD `content` TEXT NULL AFTER `state_id`;");
                                }
                
	public function safeDown()
	{

		echo "m200504_110512_bank_summary_content migrating down by doing nothing....\n";

	}
}