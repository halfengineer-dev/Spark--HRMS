<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\report\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\models\UserStatus;
use app\models\search\User as UserSearch;
use app\models\search\UserStatus as UserStatusModel;
use Yii;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;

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
                            'employee',
                            'report',
                            'status'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'status'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'assignment'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ]
                ]
            ]
        ];
    }

    public function actionAssignment($company_id = null)
    {
        $searchModel = new UserSearch();
        $count_assigned = 0;
        $count_unassigned = 0;
        $active_arr = [];
        $notassignProvider = [];
        $assignedProvider = [];

        $query = User::find()->alias('u')
            ->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ])
            ->joinWith('profile as p');
        if ($company_id != null) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        $active_arr = $query->all();
        $activeProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        foreach ($active_arr as $user) {
            $countMyTasks = Task::getMy($user->id)->count();
            $countMyTestRequests = Request::getMy($user->id)->count();
            if ($countMyTasks == 0 && $countMyTestRequests == 0) {

                $notassignProvider[] = $user;
            }
        }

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
            'count_unassigned' => count($notassignProvider),
            'count_assigned' => count($assignedProvider),
            'unAssignedDataProvider' => $unAssignedDataProvider,
            'assignedDataProvider' => $assignedDataProvider,
            'company_id' => $company_id
        ]);
    }

    public function actionEmployee()
    {
        return $this->render('employee');
    }

    public function actionReport($duration = 'yearly', $company_id = null, $year = null)
    {
        if ($duration != "yearly") {
            $year = isset($year) ? $year : date('Y-m');
            $users = User::daily(null, null, 'created_on', $year);
            $deletedUsers = User::daily([
                User::STATE_DELETED,
                User::STATE_BANNED
            ], null, 'last_visit_time', $year);
        } else {
            $year = isset($year) ? $year : date('Y');
            $users = User::monthly(null, null, 'created_on', $year);
            $deletedUsers = User::monthly([
                User::STATE_DELETED,
                User::STATE_BANNED
            ], null, 'last_visit_time', $year);
        }

        return $this->render('report', [
            'users' => $users,
            'deletedUsers' => $deletedUsers,
            'duration' => $duration,
            'year' => $year,
            'company_id' => $company_id
        ]);
    }

    public function actionStatus()
    {
        $model = new UserStatus();
        $searchModel = new UserStatusModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $model->date = date('Y-m-d');
        $get = Yii::$app->request->get();
        if (isset($get['UserStatus']))
            $model->setAttributes($get['UserStatus']);
        if (isset($get['UserStatus']['date'])) {
            return $this->render('detail-report', [
                'date' => $get['UserStatus']['date'],
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel
            ]);
        } else {
            return $this->render('user-status', [
                'model' => $model
            ]);
        }
    }
}
