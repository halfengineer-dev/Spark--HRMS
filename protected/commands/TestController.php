<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;
use app\models\User;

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

    public static function log($string)
    {
        echo $string . PHP_EOL;
    }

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

    public function actionCorrectProfile()
    {
        $query = User::find();

        foreach ($query->each() as $user) {

            $profile = $user->profile;

            if ($profile) {
                if ($profile->full_name != $user->full_name) {
                    echo "Name Not Macth User ID :" . $user->id . " Profile Id :" . $profile->id . PHP_EOL;
                    if ($profile->id != $profile->resume_id) {
                        echo "Profile resume_id mis_match " . $profile->id . PHP_EOL;
                    }
                }
            }
        }
    }
}

