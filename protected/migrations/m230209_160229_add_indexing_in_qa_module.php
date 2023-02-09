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
class m230209_160229_add_indexing_in_qa_module extends Migration
{

    public function safeUp()
    {
        $qa_type = Yii::$app->db->schema->getTableSchema('{{%qa_type}}');
        if ($qa_type) {
            try {
                $this->execute("ALTER TABLE {{%qa_type}} ADD INDEX `state_id` (`state_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
        }
        $qa_test_case = Yii::$app->db->schema->getTableSchema('{{%qa_test_case}}');
        if ($qa_test_case) {
            try {
                $this->execute("ALTER TABLE {{%qa_test_case}} ADD INDEX `state_id` (`state_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
            try {
                $this->execute("ALTER TABLE {{%qa_test_case}} ADD INDEX `priority_id` (`priority_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
            try {
                $this->execute("ALTER TABLE {{%qa_test_case}} ADD INDEX `platform_id` (`platform_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
        }

        $qa_test_case_type = Yii::$app->db->schema->getTableSchema('{{%qa_test_case_type}}');
        if ($qa_test_case_type) {
            try {
                $this->execute("ALTER TABLE {{%qa_test_case_type}} ADD INDEX `state_id` (`state_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
        }

        $qa_device = Yii::$app->db->schema->getTableSchema('{{%qa_device}}');
        if ($qa_device) {
            try {
                $this->execute("ALTER TABLE {{%qa_device}} ADD INDEX `state_id` (`state_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
        }

        $qa_module = Yii::$app->db->schema->getTableSchema('{{%qa_module}}');
        if ($qa_module) {
            try {
                $this->execute("ALTER TABLE {{%qa_module}} ADD INDEX `state_id` (`state_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
        }

        $qa_test_plan = Yii::$app->db->schema->getTableSchema('{{%qa_test_plan}}');
        if ($qa_test_plan) {
            try {
                $this->execute("ALTER TABLE {{%qa_test_plan}} ADD INDEX `state_id` (`state_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
            try {
                $this->execute("ALTER TABLE {{%qa_test_plan}} ADD INDEX `platform_id` (`platform_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
        }

        $qa_result = Yii::$app->db->schema->getTableSchema('{{%qa_result}}');
        if ($qa_result) {
            try {
                $this->execute("ALTER TABLE {{%qa_result}} ADD INDEX `state_id` (`state_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
            try {
                $this->execute("ALTER TABLE {{%qa_result}} ADD INDEX `test_request_id` (`test_request_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
        }

        $qa_timer = Yii::$app->db->schema->getTableSchema('{{%qa_timer}}');
        if ($qa_timer) {
            try {
                $this->execute("ALTER TABLE {{%qa_timer}} ADD INDEX `state_id` (`state_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
            try {
                $this->execute("ALTER TABLE {{%qa_timer}} ADD INDEX `request_id` (`request_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
        }

        $qa_issue = Yii::$app->db->schema->getTableSchema('{{%qa_issue}}');
        if ($qa_issue) {
            try {
                $this->execute("ALTER TABLE {{%qa_issue}} ADD INDEX `state_id` (`state_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
            try {
                $this->execute("ALTER TABLE {{%qa_issue}} ADD INDEX `test_request_id` (`test_request_id`); ");
            } catch (\Exception $ex) {
                echo $ex->getMessage();
            }
        }
    }

    public function safeDown()
    {
        echo "m230209_160229_add_indexing_in_qa_module migrating down by doing nothing....\n";
    }
}