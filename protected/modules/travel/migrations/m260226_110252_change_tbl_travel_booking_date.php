<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
use yii\db\Migration;

/**
 * php console.php module/migrate
 */
class m260226_110252_change_tbl_travel_booking_date extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%travel_booking}}');
        if (isset($table->columns['start_time'])) {
            $this->alterColumn('{{%travel_booking}}', 'start_time', $this->dateTime()
                ->defaultValue(null));
        }
        if (isset($table->columns['end_time'])) {
            $this->alterColumn('{{%travel_booking}}', 'end_time', $this->dateTime()
                ->defaultValue(null));
        }
    }

    public function safeDown()
    {
        echo "m260226_110252_change_tbl_travel_booking_date migrating down by doing nothing....\n";
    }
}