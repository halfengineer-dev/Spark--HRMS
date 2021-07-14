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
 * php console.php module/migrate
 */
class m210713_130718_add_tbl_employee_bond extends Migration
{

    public function safeUp()
    {
        $this->execute("DROP TABLE IF EXISTS `tbl_employee_bond`;
  CREATE TABLE `tbl_employee_bond` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `amount` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `valid_till` datetime NOT NULL,
  `cheque_no` varchar(128) COLLATE utf8_unicode_ci DEFAULT NULL,
  `terms` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `document_file` varchar(128) COLLATE utf8_unicode_ci DEFAULT NULL,
  `employee_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL DEFAULT 0,
  `state_id` int(11) NOT NULL DEFAULT 0,
  `created_on` datetime NOT NULL,
  `created_by_id` int(11) NOT NULL,
 PRIMARY KEY (`id`),
 INDEX(`employee_id`),
 INDEX(`state_id`),
 INDEX(`created_on`),
 INDEX(`created_by_id`),
 KEY `fk_employee_bond_employee_id` (`employee_id`),
 KEY `fk_employee_bond_created_by_id` (`created_by_id`),
 CONSTRAINT `fk_employee_bond_created_by_id` FOREIGN KEY (`created_by_id`) REFERENCES `tbl_user` (`id`),
 CONSTRAINT `fk_employee_bond_employee_id` FOREIGN KEY (`employee_id`) REFERENCES `tbl_employee_profile` (`id`)");
    }

    public function safeDown()
    {
        echo "m210713_130718_add_tbl_employee_bond migrating down by doing nothing....\n";
    }
}