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
use app\modules\employee\models\search\Roaster;
use Yii;
use yii\data\ArrayDataProvider;
use app\modules\payroll\models\Attendance;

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
                            'wfh'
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
        $year = isset($year) ? $year : date('Y');
        $users = User::monthly(null, null, 'created_on', $year . '-01-01');
        $deletedUsers = User::monthly([
            User::STATE_DELETED,
            User::STATE_BANNED
        ], null, 'last_visit_time', $year . '-01-01');
        $activeUsers = Attendance::monthly(null, null, 'month', $year . '-01-01');
        $dataArray = [];
        foreach (array_keys($activeUsers) as $key) {
            $columns['time'] = $key;
            $columns['activeUsers'] = $activeUsers[$key];
            $columns['newUsers'] = $users[$key];
            $columns['deletedUsers'] = $deletedUsers[$key];
            $dataArray[$key] = $columns;
        }
        $dataProvider = new ArrayDataProvider([
            'allModels' => $dataArray
        ]);
        return $this->render('report', [
            'users' => $users,
            'deletedUsers' => $deletedUsers,
            'activeUsers' => $activeUsers,
            'dataProvider' => $dataProvider,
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

    public function actionWfh($duration = 30)
    {
        $searchModel = new Roaster();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);

        return $this->render('wfh-employees', [
            'duration' => $duration,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
}

