<?php
 
 


use yii\db\Migration;

class m190716_180748_tbl_payroll_indexing extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_payroll_head` ADD INDEX(`title`);
ALTER TABLE `tbl_payroll_head` ADD INDEX(`state_id`);
ALTER TABLE `tbl_payroll_head` ADD INDEX(`created_on`);

ALTER TABLE `tbl_payroll_month` ADD INDEX(`title`);
ALTER TABLE `tbl_payroll_month` ADD INDEX(`month`);
ALTER TABLE `tbl_payroll_month` ADD INDEX(`company_id`);

ALTER TABLE `tbl_payroll_item` ADD INDEX(`title`);
ALTER TABLE `tbl_payroll_item` ADD INDEX(`month`);
ALTER TABLE `tbl_payroll_item` ADD INDEX(`head_id`);
ALTER TABLE `tbl_payroll_item` ADD INDEX(`employee_id`);

ALTER TABLE `tbl_payroll_salary_slip` ADD INDEX(`title`);
ALTER TABLE `tbl_payroll_salary_slip` ADD INDEX(`month`);
ALTER TABLE `tbl_payroll_salary_slip` ADD INDEX(`gross`);
ALTER TABLE `tbl_payroll_salary_slip` ADD INDEX(`state_id`);
ALTER TABLE `tbl_payroll_salary_slip` ADD INDEX(`company_id`);
ALTER TABLE `tbl_payroll_salary_slip` ADD INDEX(`employee_id`);

ALTER TABLE `tbl_payroll_setting` ADD INDEX(`title`);
ALTER TABLE `tbl_payroll_setting` ADD INDEX(`key`);

ALTER TABLE `tbl_payroll_transfer` ADD INDEX(`title`);
ALTER TABLE `tbl_payroll_transfer` ADD INDEX(`month`);
ALTER TABLE `tbl_payroll_transfer` ADD INDEX(`state_id`);
ALTER TABLE `tbl_payroll_transfer` ADD INDEX(`company_id`);

ALTER TABLE `tbl_payroll_transfer_item` ADD INDEX(`title`);
ALTER TABLE `tbl_payroll_transfer_item` ADD INDEX(`amount`);
ALTER TABLE `tbl_payroll_transfer_item` ADD INDEX(`month`);
ALTER TABLE `tbl_payroll_transfer_item` ADD INDEX(`employee_id`);
ALTER TABLE `tbl_payroll_transfer_item` ADD INDEX(`transfer_id`);");
                                }
                
	public function safeDown()
	{

		echo "m190716_180748_tbl_payroll_indexing migrating down by doing nothing....\n";

	}
}