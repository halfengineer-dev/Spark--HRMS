<?php
use yii\db\Migration;

/**
 * Class m220513_074015_add_column_in_count_out_count_to_tbl_attendance_record
 */
class m220513_074015_add_column_in_count_out_count_to_tbl_attendance_record extends Migration
{

    public function safeUp()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%attendance_record}}');
        if (! isset($table->columns['in_count'])) {
            $this->addColumn('{{%attendance_record}}', 'in_count', $this->integer()
                ->defaultValue(0)
                ->after('in_time'));
        }
        if (! isset($table->columns['out_count'])) {
            $this->addColumn('{{%attendance_record}}', 'out_count', $this->integer()
                ->defaultValue(0)
                ->after('out_time'));
        }
    }

    /**
     *
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $table = Yii::$app->db->schema->getTableSchema('{{%attendance_record}}');
        if (isset($table->columns['in_count'])) {
            $this->dropColumn('{{%attendance_record}}', 'in_count');
        }
        if (isset($table->columns['out_count'])) {
            $this->dropColumn('{{%attendance_record}}', 'out_count');
        }
    }
}
