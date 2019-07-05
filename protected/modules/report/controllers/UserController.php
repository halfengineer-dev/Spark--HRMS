<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\report\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\models\search\User as UserSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'ruleConfig' => [
                    'class' => AccessRule::className()
                ],
                'rules' => [
                    [
                        'actions' => [
                            'assignment'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isManager();
                        }
                    ]
                ]
            ]
        ];
    }

    public function actionAssignment()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $count_assigned = 0;
        $count_unassigned = 0;
        $active_arr = [];
        $notassignProvider = [];
        $assignedProvider = [];
        $query = User::find()->andWhere([
            'state_id' => User::STATE_ACTIVE
        ]);
        $active_arr = $query->all();
        $activeProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        $countactive = $activeProvider->getCount();
        if (! empty($active_arr)) {
            foreach ($active_arr as $user) {

                $countMyTasks = $user->countMyTasks;
                $countMyTestRequests = $user->countMyTests;
                if ($countMyTasks == 0 && $countMyTestRequests == 0) {
                    $count_unassigned ++;
                    $notassignProvider[] = $user;
                }
            }
        }

        $count_assigned = $countactive - $count_unassigned;
        $assignedProvider = array_diff($active_arr, $notassignProvider);

        $unAssignedDataProvider = new ArrayDataProvider([
            'allModels' => $notassignProvider,
            'sort' => [
                'attributes' => [
                    'id',
                    'full_name',
                    'email',
                    'department_id',
                    'role_id',
                    'state_id'
                ]
            ]
        ]);

        $assignedDataProvider = new ArrayDataProvider([
            'allModels' => $assignedProvider,
            'sort' => [
                'attributes' => [
                    'id',
                    'full_name',
                    'email',
                    'department_id',
                    'role_id',
                    'state_id'
                ]
            ]
        ]);

        return $this->render('index', [
            'active' => $activeProvider,
            'searchModel' => $searchModel,
            'countactive' => $countactive,
            'count_unassigned' => $count_unassigned,
            'count_assigned' => $count_assigned,
            'unAssignedDataProvider' => $unAssignedDataProvider,
            'assignedDataProvider' => $assignedDataProvider
        ]);
    }
}
