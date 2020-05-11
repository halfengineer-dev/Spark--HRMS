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
class m200512_020547_transcation_completed_on_default_null extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_finance_transaction` CHANGE `completed_on` `completed_on` DATETIME NULL;");
                                }
                
	public function safeDown()
	{

		echo "m200512_020547_transcation_completed_on_default_null migrating down by doing nothing....\n";

	}
}