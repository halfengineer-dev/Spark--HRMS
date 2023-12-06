<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;
use app\models\App;
use app\models\Feed;
use app\modules\comment\models\Comment;
use Yii;

class TestController extends TConsoleController
{

    private $models = [

        'app\modules\blog\models\Category',
        'app\modules\blog\models\Post',
        'app\modules\company\models\Company',
        'app\modules\pms\models\ProjectType',
        'app\modules\pms\models\Client',
        'app\modules\pms\models\Project',
        'app\modules\pms\models\Platform',
        'app\modules\pms\models\TaskType',
        'app\modules\pms\models\Task',
        'app\modules\pms\models\Team',
        'app\modules\pms\models\ClientFeedback',
        'app\modules\pms\models\Milestone',
        'app\modules\pms\models\Invoice',
        'app\models\Department',
        'app\modules\skill\models\Type',
        'app\modules\skill\models\Skill',
        'app\modules\training\models\Session',
        'app\modules\training\models\Feedback',
        'app\modules\training\models\Skill',
        'app\modules\employee\models\Designation',
        'app\modules\employee\models\Profile',
        'app\modules\employee\models\Address',
        'app\modules\employee\models\Attributes',
        'app\modules\employee\models\AwardType',
        'app\modules\employee\models\Award',
        'app\modules\employee\models\Bank',
        'app\modules\employee\models\Document',
        'app\modules\employee\models\Education',
        'app\modules\employee\models\Family',
        'app\modules\employee\models\Fitness',
        'app\modules\employee\models\HealthCard',
        'app\modules\employee\models\Identity',
        'app\modules\employee\models\Reference',
        'app\modules\employee\models\Relieve',
        'app\modules\employee\models\Warning',
        'app\modules\employee\models\WorkHistory',
        'app\modules\employee\models\Skill',
        'app\modules\poll\models\Type',
        'app\modules\poll\models\Post',
        'app\modules\poll\models\Response'
    ];

    /**
     * reset data.
     */
    public function actionIndex()
    {
        $this->actionClean();
        $this->actionData();
    }

    /**
     * Remove table
     */
    public function actionClean()
    {
        foreach ($this->models as $model) {
            self::log("adding " . $model);
            if (method_exists($model, 'truncate')) {
                $model::cleanup();
                $model::truncate();
            }
        }
    }

    /**
     * Add data
     */
    public function actionData($count = 1)
    {
        foreach ($this->models as $model) {
            self::log("adding " . $model);
            if (method_exists($model, 'addTestData')) {
                $model::addTestData($count);
            }
        }
    }

    /**
     * Add data
     */
    public function actionPartition($days = 365)
    {
        echo Feed::createPartition();
    }

    /**
     * Remove orphan data
     */
    public function actionFeeds()
    {
        $query = Feed::find()->orderBy('id asc');

        // Event::logQuery($query);
        Feed::log("Cleaning up Feeds : " . $query->count());
        foreach ($query->batch(100) as $feeds) {
            foreach ($feeds as $feed) {

                if (is_null($feed->getModel())) {
                    Feed::log("Deleting  Event :" . $feed->id . ' - ' . $feed);
                    try {
                        $feed->delete();
                    } catch (\Exception $e) {
                        echo $e->getMessage();
                        echo $e->getTraceAsString();
                    }
                }
            }
        }
    }

    public function actionComments()
    {
        $query = Comment::find()->orderBy('id asc');

        // Event::logQuery($query);
        // Feed::log("Cleaning up Feeds : " . $query->count());
        foreach ($query->batch(100) as $feeds) {
            foreach ($feeds as $feed) {
                if (is_null($feed->getModel())) {
                    Feed::log("Deleting  feed :" . $feed->id . ' - ' . $feed);
                    try {
                        $feed->delete();
                    } catch (\Exception $e) {
                        echo $e->getMessage();
                        echo $e->getTraceAsString();
                    }
                }
            }
        }
    }

    /**
     * Discard table
     */
    public function actionDbDiscard()
    {
        $sqlDiscard = '' . PHP_EOL;
        $sqlImport = '' . PHP_EOL;
        $tables = Yii::$app->db->getSchema()->getTableNames();
        foreach ($tables as $table) {
            self::log("table: " . $table);
            $sqlDiscard .= 'ALTER TABLE `' . $table . '` DISCARD TABLESPACE;' . PHP_EOL;
            $sqlImport .= 'ALTER TABLE `' . $table . '` IMPORT TABLESPACE;' . PHP_EOL;
        }
        self::log("===================== ");
        self::log($sqlDiscard);
        self::log("===================== ");
        self::log($sqlImport);
        self::log("===================== ");
    }

    /**
     * Test the apps added
     */
    public function actionApps()
    {
        $query = App::find()->orderBy('id ASC');

        self::log('Testing count :' . $query->count());
        foreach ($query->each() as $model) {
            $model->test();
        }
        return 0;
    }
}

