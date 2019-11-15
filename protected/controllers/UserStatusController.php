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
namespace app\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\models\UserStatus;
use app\models\search\UserStatus as UserStatusSearch;
use app\modules\attendance\models\LeaveRequest;
use app\modules\pms\models\ProjectStatus;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\helpers\VarDumper;

/**
 * UserStatusController implements the CRUD actions for UserStatus model.
 */
class UserStatusController extends TController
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
                            'clear',
                            'delete',
                            'mass'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'all-rejected'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR'
                        ]
                    ],
                    [
                        'actions' => [
                            'index',
                            'add',
                            'view',
                            'update',
                            'ajax',
                            'rejected',
                            'pending'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ]
                ]
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => [
                        'post'
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all UserStatus models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new UserStatusSearch();
        $params = Yii::$app->request->queryParams;
        if (is_numeric($id)) {
            $user = User::findOne($id);
            if (is_null($user)) {
                throw new NotFoundHttpException('The requested user does not exist.');
            }
            $searchModel->created_by_id = $user->id;
            $params['UserStatus']['created_by_id'] = $user->id;
        }
        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);
        if (\yii::$app->request->isAjax && $id != null) {
            return $this->renderAjax('_ajax-grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider
            ]);
        }
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            't.created_by_id' => \Yii::$app->user->id
        ]);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single UserStatus model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id, $on_leave = null)
    {
        $max_time = "08:30";

        if (! empty($on_leave))
            $max_time = "05:30";
        $model = $this->findModel($id);
        if (! yii::$app->user->identity->hasRank('100000') && $model->final_time < UserStatus::getSeconds($max_time)) {
            Yii::$app->session->setFlash('fail', '<i class="fa fa-exclamation-triangle vd_red"></i> Your working hours ( Work Time + Extra Time ) are less than ' . $max_time . ' hours !');
        }

        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    public function actionAllRejected()
    {
        $searchModel = new UserStatusSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            't.state_id' => UserStatus::STATE_REJECTED
        ]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Creates a new UserStatus model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd()
    {
        $today_status = UserStatus::findOne([
            'date' => date('Y-m-d'),
            'created_by_id' => Yii::$app->user->id
        ]);

        if ($today_status != null) {
            return $this->redirect($today_status->getUrl('update'));
        }
        $model = new UserStatus();
        $model->loadDefaultValues();
        $model->date = date('Y-m-d');
        $model->extra_time = 0;
        $model->state_id = UserStatus::STATE_SUBMITTED;

        $model->work_done = "";
        $model->work_pending = "";
        $model->work_time = "00:00:00";
        $model->extra_time = "00:00";
        $projects = ProjectStatus::find()->where([
            'created_by_id' => Yii::$app->user->id,
            'date' => date('Y-m-d')
        ]);

        if ($projects != null) {
            $time = '0';
            foreach ($projects->each() as $project) {
                if (! empty($project->work_done))
                    $model->work_done .= "<br/><h3>" . $project->project . ' ' . "[" . $project->workTime . "]" . "</h3>" . $project->work_done;
                if (! empty($project->work_pending))
                    $model->work_pending .= "<br/><h3>" . $project->project . "</h3>" . $project->work_pending;

                $time += $project->work_time;
            }
        }

        $time += $model->todayTicketTime();
        $time += $model->todayPermissionTime();

        if ($projects != null && $projects->count() == 0) {
            $model->addError('work_time', 'Please submit your project status first.');
        }

        $query = UserStatus::find();
        $query->andWhere([
            'created_by_id' => Yii::$app->user->id,
            'state_id' => UserStatus::STATE_REJECTED
        ]);

        $statusCount = $query->count();
        if ($statusCount >= 2) {
            $model->addError('date', "You have " . $statusCount . " user status unapproved. You must get this status approved from project manager !");
        }

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        $worktime_minutes = gmdate('H:i', $time);
        if ($statusCount <= 1) {

            if ($model->load($post)) {

                $query = LeaveRequest::find()->andWhere([
                    'created_by_id' => Yii::$app->user->id,
                    'state_id' => LeaveRequest::STATE_APPROVED,
                    'start_date' => date('Y-m-d')
                ])
                    ->andWhere([
                    '!=',
                    'is_halfday',
                    '0'
                ])
                    ->one();
                // / TODO
                $leave_id = null;
                $max_time = UserStatus::getSeconds("08:30:00");
                if (! empty($query)) {
                    $max_time = UserStatus::getSeconds("05:30:00");
                    $leave_id = $query->id;
                }
                $model->work_time = UserStatus::getSeconds($worktime_minutes);
                $extra_time = UserStatus::getSeconds($post['UserStatus']['extra_time']);
                $model->extra_time = $extra_time;

                $model->final_time = $model->work_time + $extra_time;

                if ($model->save()) {
                    $this->redirect([
                        'view',
                        'id' => $model->id,
                        'on_leave' => $leave_id
                    ]);
                }
            }
        }
        $model->work_time = $worktime_minutes;
        $this->updateMenuItems($model);
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing UserStatus model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (! ($model->isEditAllowed()))
            throw new HttpException(403, Yii::t('app', 'User status is in approved state, You Cannot update your user status.'));

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if (isset($post['UserStatus']['work_time'])) {
                $model->work_time = UserStatus::getSeconds($post['UserStatus']['work_time']);
            }
            if (isset($post['UserStatus']['extra_time'])) {
                $model->extra_time = UserStatus::getSeconds($post['UserStatus']['extra_time']);
            }
            $model->final_time = $model->work_time + $model->extra_time;

            if (! $model->save()) {
                $model->work_time = $model->getWorkTime();
                $model->extra_time = $model->getExtraTime();
            }
            return $this->redirect($model->getUrl());
        }
        $model->final_time = $model->work_time + $model->extra_time;
        $model->work_time = gmdate('H:i', $model->work_time);
        $model->extra_time = gmdate('H:i', $model->extra_time);
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing UserStatus model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (\yii::$app->request->post()) {
            $model->delete();
            return $this->redirect([
                'index'
            ]);
        }
        return $this->render('delete', [
            'model' => $model
        ]);
    }

    public function actionPending()
    {
        $searchModel = new UserStatusSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                UserStatus::STATE_REJECTED,
                UserStatus::STATE_SUBMITTED
            ]
        ]);

        $dataProvider->query->andWhere([
            't.created_by_id' => \Yii::$app->user->id
        ]);
        $this->updateMenuItems();
        return $this->render('rejected', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionRejected()
    {
        $searchModel = new UserStatusSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                UserStatus::STATE_REJECTED
            ]
        ]);

        $dataProvider->query->andWhere([
            't.created_by_id' => \Yii::$app->user->id
        ]);
        return $this->render('rejected', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Truncate an existing UserStatus model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = UserStatus::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            UserStatus::truncate();
        }
        \Yii::$app->session->setFlash('success', 'UserStatus Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = UserStatus::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Finds the UserStatus model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return UserStatus the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = UserStatus::findOne($id)) !== null) {

            if ($accessCheck && ! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));

            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    protected function updateMenuItems($model = null)
    {
        switch (\Yii::$app->controller->action->id) {

            case 'add':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;
            case 'pending':
            case 'index':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
                        ],
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to delete all items?"
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            case 'update':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;

            default:
            case 'view':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete')
                            // 'visible' => User::isAdmin ()
                        ];
                    }
                }
        }
    }
}
