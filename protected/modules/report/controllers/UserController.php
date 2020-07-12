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
use app\models\search\UserStatus as UserStatusModel;
use Yii;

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
                            'status',
                            'wfh-employees'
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
                    ]
                ]
            ]
        ];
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

    public function actionWfhEmployees($duration = null, $company_id = null, $year = null)
    {
        $searchModel = new UserStatusModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->where([
            'in',
            't.state_id',
            [
                UserStatus::STATE_SUBMITTED,
                UserStatus::STATE_REJECTED,
                UserStatus::STATE_APPROVED
            ]
        ])
            ->andWhere([
            '>',
            'date',
            date('Y-m-d', strtotime('-4 days'))
        ])
            ->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);

        return $this->render('wfh-employees', [
            'duration' => $duration,
            'year' => $year,
            'company_id' => $company_id,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
}

