<?php
 
 


use yii\db\Migration;

class m190715_110744_indexing extends Migration{
    public function safeUp()
	{
                                    $this->execute("ALTER TABLE `tbl_email_queue` ADD INDEX(`from_email`);
ALTER TABLE `tbl_email_queue` ADD INDEX(`to_email`);
ALTER TABLE `tbl_email_queue` ADD INDEX(`state_id`);
ALTER TABLE `tbl_email_queue` ADD INDEX(`model_type`);
ALTER TABLE `tbl_email_queue` ADD INDEX(`model_id`);


ALTER TABLE `tbl_feed` ADD INDEX(`model_id`);
ALTER TABLE `tbl_feed` ADD INDEX(`model_type`);
ALTER TABLE `tbl_feed` ADD INDEX(`state_id`);
ALTER TABLE `tbl_feed` ADD INDEX(`created_on`);


ALTER TABLE `tbl_file` ADD INDEX(`name`);
ALTER TABLE `tbl_file` ADD INDEX(`model_type`);
ALTER TABLE `tbl_file` ADD INDEX(`model_id`);
ALTER TABLE `tbl_file` ADD INDEX(`project_id`);
ALTER TABLE `tbl_file` ADD INDEX(`create_time`);


ALTER TABLE `tbl_log` ADD INDEX(`error`);
ALTER TABLE `tbl_log` ADD INDEX(`created_on`);


ALTER TABLE `tbl_login_history` ADD INDEX(`user_id`);
ALTER TABLE `tbl_login_history` ADD INDEX(`user_ip`);


ALTER TABLE `tbl_notice` ADD INDEX(`title`);
ALTER TABLE `tbl_notice` ADD INDEX(`model_type`);
ALTER TABLE `tbl_notice` ADD INDEX(`model_id`);
ALTER TABLE `tbl_notice` ADD INDEX(`state_id`);
ALTER TABLE `tbl_notice` ADD INDEX(`created_on`);


ALTER TABLE `tbl_page` ADD INDEX(`title`);
ALTER TABLE `tbl_page` ADD INDEX(`state_id`);
ALTER TABLE `tbl_page` ADD INDEX(`created_on`);


ALTER TABLE `tbl_calendar` ADD INDEX(`event`);
ALTER TABLE `tbl_calendar` ADD INDEX(`model_type`);
ALTER TABLE `tbl_calendar` ADD INDEX(`model_id`);
ALTER TABLE `tbl_calendar` ADD INDEX(`state_id`);


ALTER TABLE `tbl_setting` ADD INDEX(`key`);
ALTER TABLE `tbl_setting` ADD INDEX(`title`);


ALTER TABLE `tbl_user` ADD INDEX(`full_name`);
ALTER TABLE `tbl_user` ADD INDEX(`email`);
ALTER TABLE `tbl_user` ADD INDEX(`role_id`);
ALTER TABLE `tbl_user` ADD INDEX(`state_id`);
ALTER TABLE `tbl_user` ADD INDEX(`created_on`);


ALTER TABLE `tbl_department` ADD INDEX(`title`);
ALTER TABLE `tbl_department` ADD INDEX(`email`);
ALTER TABLE `tbl_department` ADD INDEX(`manager_id`);


ALTER TABLE `tbl_user_role` ADD INDEX(`title`);
ALTER TABLE `tbl_user_role` ADD INDEX(`rank_id`);


ALTER TABLE `tbl_favorite` ADD INDEX(`project_id`);
ALTER TABLE `tbl_favorite` ADD INDEX(`model_type`);
ALTER TABLE `tbl_favorite` ADD INDEX(`model_id`);
ALTER TABLE `tbl_favorite` ADD INDEX(`state_id`);
ALTER TABLE `tbl_favorite` ADD INDEX(`created_by_id`);


ALTER TABLE `tbl_user_status` ADD INDEX(`date`);
ALTER TABLE `tbl_user_status` ADD INDEX(`state_id`);
ALTER TABLE `tbl_user_status` ADD INDEX(`created_by_id`);");
                                }
                
	public function safeDown()
	{

		echo "m190715_110744_indexing migrating down by doing nothing....\n";

	}
}