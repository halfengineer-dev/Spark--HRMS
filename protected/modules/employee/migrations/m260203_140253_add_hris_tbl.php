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
class m260203_140253_add_hris_tbl extends Migration
{

    public $tables = [
        'tbl_employee_benefit' => 'tbl_hris_benefit',
        'tbl_employee_claim' => 'tbl_hris_claim',
        'tbl_employee_fine' => 'tbl_hris_fine',
        'tbl_employee_wfh_request' => 'tbl_hris_wfh_request'
    ];

    public function safeUp()
    {
        // Reference the property using $this->tables
        foreach ($this->tables as $newName => $oldName) {
            if ($this->db->getTableSchema($oldName) && ! $this->db->getTableSchema($newName)) {
                $this->renameTable($oldName, $newName);
            } else {
                echo "Skipping $oldName: Table not found or target already exists.\n";
            }
        }
    }

    public function safeDown()
    {
        // Reverse the logic: Rename newName back to oldName
        foreach ($this->tables as $newName => $oldName) {
            if ($this->db->getTableSchema($newName)) {
                $this->renameTable($newName, $oldName);
            }
        }
    }
}