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
use yii\helpers\VarDumper;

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
        // echo $to_user_id;die;
        // // Get all Timer of users
        $timers = Timer::find()->where([
            'created_by_id' => $from_user_id
        ]);

        // / Deletes user all old Timer .
        foreach ($timers as $timer) {
            // / $timer->delete();
        }

        // / Finds User all Team
        $teams = Team::find()->where([
            'user_id' => $from_user_id
        ]);
        // //// Add selected User to all project team
        if ($to_user_id != null) {
            foreach ($teams->each() as $team) {
                // $team->user_id = $to_user_id;
                // $team->updateAttributes([
                // 'user_id'
                // ]);
                // / Remove user from all Team
                // $team->delete();
            }
        }

        $projects = Project::find()->where([
            'manager_id' => $from_user_id
        ])->andWhere([
            'not in',
            'state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);

        // //// Asssign All projects of user to selected User
        if ($to_user_id != null && $projects != null) {
            foreach ($projects->each() as $project) {
                $project->manager_id = $to_user_id;
                $project->updateAttributes([
                    'manager_id'
                ]);
            }
        } else {
            $data['Projects'] = $projects->count();
        }

        $tasks = Task::find()->where([
            'assign_to_id' => $from_user_id
        ])->andWhere([
            'not in',
            'state_id',
            [
                Task::STATE_CLOSED,
                Task::STATE_UNDERREVIEW
            ]
        ]);

        // //// Asssign All projects of user to selected User
        if ($to_user_id != null && $tasks != null) {
            foreach ($tasks->each() as $task) {
                $task->assign_to_id = $to_user_id;
                if ($task->updateAttributes([
                    'assign_to_id'
                ])) {
                    $data[$task->id] .= 'OK';
                } else {
                    $data[$task->id] = 'NOK';
                }
            }
        } else {
            $data['Tasks'] = $tasks->count();
        }

        $data = array_filter($data, function (&$item) {

            if ($item == 0) {
                return false;
            }
            return true;
        });

        return $data;
    }
}
