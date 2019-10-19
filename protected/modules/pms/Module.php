<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms;

use app\components\TController;
use app\components\TModule;
use app\modules\pms\assets\PmsAsset;
use app\modules\employee\models\Profile;
use app\modules\employee\models\AwardType;
use app\modules\employee\models\Designation;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\pms\models\Team;
use app\modules\pms\models\Timer;

/**
 * pms module definition class
 */
class Module extends TModule
{

    const NAME = 'pms';

    public $controllerNamespace = 'app\modules\pms\controllers';

    public function init()
    {
        parent::init();
        if (\Yii::$app instanceof \yii\web\Application) {

            PmsAsset::register(\Yii::$app->getView());
        }
        // custom initialization code goes here
    }

    // public $defaultRoute = 'pms';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'PMS'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//pms', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Projects'), '//pms/project', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Tasks'), '//pms/task', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Clients'), '//pms/client', 'lock', Module::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [

            'pms/<id:\d+>/<title>' => 'pms/type/view'
        ];
    }

    public static function beforeDelete($user_id)
    {
        Team::deleteRelatedAll([
            'user_id' => $user_id
        ]);

        Timer::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);
    }

    public static function transfer($from_user_id, $to_user_id = null)
    {
        $data = [];

        $data['projects'] = $projects = Project::find()->where([
            'manager_id' => $from_user_id
        ]);
        if ($to_user_id != null) {

            foreach ($projects->each() as $project) {
                $project->manager_id = $to_user_id;
                $project->updateAttributes([
                    'manager_id'
                ]);
            }
        }

        $data['tasks'] = $tasks = Task::find()->where([
            'assign_to_id' => $from_user_id
        ]);

        if ($to_user_id != null) {

            foreach ($tasks->each() as $task) {
                // $to_user_id = $request->project->manager->id;
                $task->assign_to_id = $to_user_id;
                $task->updateAttributes([
                    'assign_to_id'
                ]);
            }
        }

        return $data;
    }
}
