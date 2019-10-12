<?php
use yii\db\Migration;

class m191012_111048_tbl_pms_milestone_alter extends Migration
{

    public function safeUp()
    {
        $this->execute("
ALTER TABLE `tbl_pms_milestone`  ADD `is_extended` INT NOT NULL DEFAULT '0'  AFTER `code`;");
    }

    public function safeDown()
    {
        echo "m191012_111048_tbl_pms_milestone_alter migrating down by doing nothing....\n";
    }
}
?>