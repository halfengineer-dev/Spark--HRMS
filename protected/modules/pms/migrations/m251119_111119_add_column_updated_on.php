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
class m251119_111119_add_column_updated_on extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->getTableSchema('{{%pms_project_status}}');
        if (! isset($table->columns['updated_on'])) {
            $this->execute("ALTER TABLE `tbl_pms_project_status` ADD COLUMN `updated_on` datetime  DEFAULT NULL AFTER `created_on`;");
        }
    }

    public function safeDown()
    {
        $table = Yii::$app->db->getTableSchema('{{%pms_project_status}}');
        if (! isset($table->columns['updated_on'])) {
            $this->dropColumn('{{%pms_project_status}}', 'updated_on');
        }
    }
}