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
                            '>=9000'
                        ]
                    ]
                ]
            ]
        ];
    }

    public function actionAssignment($hours = 4, $company_id = null)
    {
        $searchModel = new UserSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->joinWith([
            'profile as p'
        ]);

        $dataProvider->query->joinWith([
            'tasks as t'
        ]);

        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW
            ]
        ]);
        $dataProvider->query->groupBy('u.id');
        $dataProvider->query->select([
            'u.*',
            'SUM(t.estimated_time) as work_time'
        ]);
        $dataProvider->query->orderBy('work_time ASC');
        if (! empty($hours)) {
            $dataProvider->query->having('work_time <= ' . (3600 * $hours));
        }
        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);

        if (! empty($company_id)) {
            $dataProvider->query->andWhere([
                'p.company_id' => $company_id
            ]);
        }

        $dataProvider->pagination->pageSize = 50;
        return $this->render('assignment', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'company_id' => $company_id,
            'hours' => $hours
        ]);
    }

    public function actionEmployee()
    {
        return $this->render('employee');
    }

    public function actionReport($duration = null, $company_id = null, $year = null)
    {
        if ($duration == "monthly") {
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
