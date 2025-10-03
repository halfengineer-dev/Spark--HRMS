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
class m251003_121035_add_column_tbl_employee_vehicle extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%employee_vehicle}}');

        if (! isset($table->columns['is_lock'])) {
            $this->execute("ALTER TABLE `tbl_employee_vehicle` ADD `is_lock` int(1) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 0");
        }
    }

    public function safeDown()
    {
        echo "m251003_121035_add_column_tbl_employee_vehicle migrating down by doing nothing....\n";
    }
}