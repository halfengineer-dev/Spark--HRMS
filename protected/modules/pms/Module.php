<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\pms;

use app\components\TController;
use app\components\TModule;
use app\models\User;
use app\modules\helpdesk\models\search\Timer;
use app\modules\pms\assets\PmsAsset;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\Task;
use app\modules\pms\models\Team;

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

        // custom initialization code goes here
    }

    public function beforeAction($action)
    {
        if (parent::beforeAction($action)) {
            if (\Yii::$app instanceof \yii\web\Application) {
                PmsAsset::register(\Yii::$app->getView());
            }
            return true;
        }
        return false;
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
            'pms/<id:\d+>/<title>' => 'pms/type/view',
            'task/<id:\d+>/<title>' => 'pms/task/view',
            'project/<id:\d+>/<title>' => 'pms/project/view',
            'pms/release-sheet' => 'pms/release-sheet-item',
            'payment/<id:\d+>' => 'pms/invoice/payment'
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

        ProjectStatus::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);
    }

    public static function transfer($from_user_id, $to_user_id = null, $softdelete = false)
    {
        $data = [];

        // /// Finds User all Team
        $teams = Team::find()->where([
            'user_id' => $from_user_id
        ]);
        // //// Add selected User to all project team
        if ($to_user_id != null) {
            foreach ($teams->each() as $team) {

                $newTeam = new Team();
                $data = $team->attributes;
                $newTeam->setAttributes($data);
                $newTeam->load($team);
                $newTeam->created_on = date('Y-m-d H:i:s');
                $newTeam->created_by_id = User::getCurrentUser();
                $newTeam->user_id = $to_user_id;

                // /// Save Assigned user to New Team
                if ($newTeam->save()) {

                    // /// Remove old user to New Team
                    $team->delete();
                }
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
                Task::STATE_FIXED,
                Task::STATE_UNDERREVIEW
            ]
        ]);
        // //// Asssign All projects of user to selected User
        if ($to_user_id != null) {
            foreach ($tasks->each() as $task) {
                $task->assign_to_id = $to_user_id;
                if ($task->save()) {
                    echo "transfered to" . $to_user_id;
                } else {
                    echo "failed";
                }
            }
        }

        $data['Tasks'] = $tasks->count();

        $data = array_filter($data, function ($item) {

            if ($item == 0) {
                return false;
            }
            return true;
        });

        return $data;
    }
}
