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
namespace app\modules\pms\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\search\ProjectStatus as ProjectStatusSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\pms\models\Invoice;
use yii\helpers\ArrayHelper;

/**
 * ProjectStatusController implements the CRUD actions for ProjectStatus model.
 */
class ProjectStatusController extends TController
{

    const ALLOWED_PENIDNG_STATUS_COUNT = 5;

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
                            'mass',
                            'verify-status',
                            'verify-project',
                            'performance',
                            'rejected',
                            'index'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'index'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasDepartment('HR') && User::hasRankGreaterThan(5000);
                        }
                    ],
                    [
                        'actions' => [
                            'verify-status',
                            'verify-project'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR'
                        ]
                    ],
                    [
                        'actions' => [
                            'rejected',
                            'pending-team-status'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ],
                    [
                        'actions' => [
                            'project',
                            'add',
                            'view',
                            'update',
                            'clone',
                            'ajax',
                            'pending',
                            'team-status'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all ProjectStatus models.
     *
     * @return mixed
     */
    public function actionProject($id)
    {
        $searchModel = new ProjectStatusSearch();
        $params = Yii::$app->request->queryParams;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if (is_null($project)) {
                throw new NotFoundHttpException('The requested project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $searchModel->project_id = $project->id;
            $params['ProjectStatus']['project_id'] = $project->id;
        }
        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);

        if (Yii::$app->request->isAjax && $id != null) {
            return $this->renderAjax('_ajax-grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'menu' => $this->menu['add']
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all ProjectStatus models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new ProjectStatusSearch();
        $params = Yii::$app->request->queryParams;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if (is_null($project)) {
                throw new NotFoundHttpException('The requested project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $searchModel->project_id = $project->id;
            $params['ProjectStatus']['project_id'] = $project->id;
        }
        $dataProvider = $searchModel->search($params);

        $this->updateMenuItems($searchModel);

        if (Yii::$app->request->isAjax && $id != null) {
            return $this->renderAjax('_ajax-grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'menu' => $this->menu['add']
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all ProjectStatus models.
     *
     * @return mixed
     */
    public function actionPerformance($id, $duration = "30", $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $startDate = date('Y-m-d', strtotime('-' . $duration . ' days'));
        $searchModel = new ProjectStatusSearch();
        $params = Yii::$app->request->queryParams;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if (is_null($project)) {
                throw new NotFoundHttpException('The requested project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $searchModel->project_id = $project->id;
            $params['ProjectStatus']['project_id'] = $project->id;
        }

        $dataProvider = $searchModel->search($params);
        // $dataProvider->query->joinWith('project.invoices as ins');
        $dataProvider->query->select([
            't.created_by_id',
            // 'SUM(ins.amount) as totalAmount',
            'SUM(t.work_time) as totalTime'
        ]);

        $invoiceQuery = $project->getInvoices()->andFilterWhere([
            '>',
            'DATE(paid_on)',
            $startDate
        ]);

        $amount = Invoice::getTotalAmount($invoiceQuery);

        $hours = $project->getTotalTime();
        if ($hours <= 0) {
            $hours = 1;
        }

        $rate = (float) $amount / $hours;

        $dataProvider->query->groupBy([
            't.created_by_id'
        ]);

        $dataProvider->sort = false;

        $this->updateMenuItems($searchModel);

        return $this->render('performance', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'rate' => $rate
        ]);
    }

    /**
     * Displays a single ProjectStatus model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);

        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new ProjectStatus model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new ProjectStatus();
        $model->loadDefaultValues();
        $model->type_id = Project::STATE_DEV;
        $model->state_id = ProjectStatus::STATE_SUBMITTED;
        $model->date = date('Y-m-d', strtotime('-8 hours'));
        $model->work_time = "00:00:00";
        $model->created_by_id = Yii::$app->user->id;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if ($project == null) {
                throw new NotFoundHttpException('The requested Project does not exist.');
            }
            if (! $project->isActive()) {
                throw new NotFoundHttpException('The requested Project is not in a valid state.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $model->project_id = $id;
            $model->type_id = $project->state_id;
        }

        $today_status = ProjectStatus::find()->where([
            'date' => $model->date,
            'project_id' => $model->project_id,
            'created_by_id' => Yii::$app->user->id
        ])->one();

        if ($today_status != null) {

            return $this->redirect($today_status->getUrl('update'));
        }

        $statusCount = ProjectStatus::find()->where([
            'created_by_id' => Yii::$app->user->id,
            'state_id' => ProjectStatus::STATE_SUBMITTED
        ])->count();

        if (($statusCount <= self::ALLOWED_PENIDNG_STATUS_COUNT) && $statusCount > 0) {
            if ($statusCount < self::ALLOWED_PENIDNG_STATUS_COUNT)
                Yii::$app->session->setFlash('error', "You have " . $statusCount . " project status unapproved. You must get this status approved from project manager !");
            if ($statusCount == self::ALLOWED_PENIDNG_STATUS_COUNT)
                $model->addError('project_id', "You have " . $statusCount . " project status unapproved. You must get this status approved from project manager !");
        }

        $work_time = $model->todayProjectWorkTime();
        $work_time += $model->todayRequestWorkTime();

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'project_id' => Project::class
        ]);
        $post = Yii::$app->request->post();

        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {

            $worktime = $post['ProjectStatus']['work_time'];
            $minute = ProjectStatus::getSeconds($worktime);

            $model->release_info = isset($model->release_info) ? $model->release_info : "";

            if (isset($post['ProjectStatus']['confirm'])) {
                $model->confirm = ProjectStatus::STATUS_CONFIRM;
            }
            if ($minute == 0 || $model->work_time == '00:00') {
                $model->addError('work_time', 'Work Time Should Not Be 00:00');
            }
            // Check only if time_tracker_required is true
            // disabled
            if ($project->time_tracker_required) {
                if (($minute - $work_time) > 15 * 60) {
                    // allow only 15 minutes extention
                    if (! User::hasRankGreaterThan(5000)) {
                        $model->addError('work_time', 'Work Time cannot be greater than task time');
                    }
                }
            }
            $model->work_time = $minute;

            if ($model->project->is_archived == Project::IS_ARCHIVED || $model->project->state_id == Project::STATE_HOLD) {
                $model->addError('project_id', "Project is in " . $model->project->getState() . " State");
            }
            if (! $model->hasErrors()) {

                if ($model->save()) {
                    return $this->goBack($model->getUrl());
                }
            }
        }
        $this->updateMenuItems();

        if ($work_time != null && $work_time != "00:00:00") {
            $model->work_time = gmdate('H:i', $work_time);
        }

        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing ProjectStatus model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (! ($model->isEditAllowed()))
            throw new HttpException(403, Yii::t('app', 'You are not allowed to Update Approved Project Status.'));

        $model->work_time = $model->getWorkTime();
        $work_time = $model->todayProjectWorkTime();
        $work_time += $model->todayRequestWorkTime();
        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            $worktime = $post['ProjectStatus']['work_time'];
            $minute = ProjectStatus::getSeconds($worktime);
            // Check only if time_tracker_required is true
            if ($model->project->time_tracker_required) {
                if (($minute - $work_time) > 15 * 60) {
                    // allow only 15 minutes extention
                    if (! User::hasRankGreaterThan(5000)) {
                        $model->addError('work_time', 'Work Time cannot be greater than task time');
                    }
                }
            }
            $model->work_time = $minute;

            if (! $model->hasErrors()) {

                if ($model->save()) {
                    return $this->goBack($model->getUrl());
                }
            }
        }
        if ($work_time != null && $work_time != "00:00:00") {
            $model->work_time = gmdate('H:i', $work_time);
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing ProjectStatus model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new ProjectStatus();
        $model->loadDefaultValues();
        $model->state_id = ProjectStatus::STATE_SUBMITTED;

        $model->date = $old->date;

        $model->release_info = $old->release_info;

        $model->work_done = $old->work_done;

        $model->work_pending = $old->work_pending;

        $model->work_time = $old->work_time;

        $model->rate = $old->rate;

        $model->type_id = $old->type_id;

        $model->project_id = $old->project_id;

        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing ProjectStatus model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (Yii::$app->request->post()) {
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
        $searchModel = new ProjectStatusSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                ProjectStatus::STATE_SUBMITTED,
                ProjectStatus::STATE_REJECTED
            ]
        ]);
        $dataProvider->query->andWhere([
            't.created_by_id' => Yii::$app->user->id
        ]);
        $this->updateMenuItems();
        return $this->render('rejected', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionTeamStatus()
    {
        $user = \Yii::$app->user->identity;

        $queryManagedUsers = $user->getManagedUsers();

        $searchModel = new ProjectStatusSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                ProjectStatus::STATE_SUBMITTED,
                ProjectStatus::STATE_REJECTED
            ]
        ])->andWhere([
            'in',
            't.created_by_id',
            $queryManagedUsers->select('id')
        ]);
        $this->updateMenuItems();
        return $this->render('rejected', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Renders the all pending pending project status
     *
     * @return string
     */
    public function actionPendingTeamStatus()
    {
        $user = \Yii::$app->user->identity;

        $team_users = User::findActive()->andWhere([
            'type_id' => $user->type_id
        ]);
        $managedProjects = [];

        foreach ($team_users->each() as $user) {
            $managedProjects = ArrayHelper::merge($managedProjects, $user->getProjectsManaged()
                ->select('id')
                ->column());
        }

        $searchModel = new ProjectStatusSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                ProjectStatus::STATE_SUBMITTED,
                ProjectStatus::STATE_REJECTED
            ]
        ])->andWhere([
            'in',
            'project_id',
            $managedProjects
        ]);
        $this->updateMenuItems();
        return $this->render('team-pending-status', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionRejected()
    {
        $searchModel = new ProjectStatusSearch();
        $params = Yii::$app->request->queryParams;
        $params['ProjectStatus']['state_id'] = ProjectStatus::STATE_REJECTED;
        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems();
        return $this->render('rejected', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionVerifyProject($id)
    {
        $project = Project::findOne($id);
        if (empty($project)) {
            throw new NotFoundHttpException('Project Not Found.');
        }

        $query = $project->getPendingProjectStatuses();

        foreach ($query->each() as $status) {
            if ($status->state_id == ProjectStatus::STATE_SUBMITTED) {
                $status->state_id = ProjectStatus::STATE_APPROVED;
                $status->save();
            }
        }
        \Yii::$app->session->setFlash('info', 'All pending status approved');
        $this->redirect(\Yii::$app->request->referrer);
    }

    public function actionVerifyStatus($id)
    {
        $user = User::findOne($id);
        if (empty($user)) {
            throw new NotFoundHttpException('User Not Found.');
        }

        $query = $user->getPendingProjectStatuses();

        foreach ($query->each() as $status) {
            if ($status->state_id == ProjectStatus::STATE_SUBMITTED) {
                $status->state_id = ProjectStatus::STATE_APPROVED;
                $status->save();
            }
        }
        \Yii::$app->session->setFlash('info', 'All pending status approved');
        $this->redirect(\Yii::$app->request->referrer);
    }

    /**
     * Truncate an existing ProjectStatus model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = ProjectStatus::find();

        if ($truncate) {
            ProjectStatus::truncate();
        } else {
            foreach ($query->each() as $model) {
                $model->delete();
            }
        }
        Yii::$app->session->setFlash('success', 'ProjectStatus Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the ProjectStatus model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return ProjectStatus the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = ProjectStatus::findOne($id)) !== null) {
            if ($accessCheck && ! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));

            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    protected function updateMenuItems($model = null)
    {
        switch (Yii::$app->controller->action->id) {

            case 'add':
                {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;
            case 'project':
            case 'index':
                {

                    if (isset($model->project_id)) {

                        $this->menu['verify-project'] = [
                            'label' => '<span class="glyphicon glyphicon-check"></span>Approve All',
                            'title' => Yii::t('app', 'Approve All'),
                            'url' => [
                                'verify-project',
                                'id' => Yii::$app->request->get('id')
                            ],
                            'visible' => User::hasDepartment('HR') || User::isAdmin()
                        ];
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>',
                            'title' => Yii::t('app', 'Add'),
                            'url' => [
                                'add',
                                'id' => $model->project_id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                    }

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
                    /*
                     * $this->menu['add'] = [
                     * 'label' => '<span class="glyphicon glyphicon-plus"></span>',
                     * 'title' => Yii::t('app', 'add'),
                     * 'url' => [
                     * 'add',
                     * 'id' => $model->id
                     * ]
                     * // 'visible' => User::isAdmin ()
                     * ];
                     */
                    $this->menu['view'] = [
                        'label' => '<span class="fa fa-eye"></span>',
                        'title' => Yii::t('app', 'view'),
                        'url' => [
                            'view',
                            'id' => $model->id
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['index'] = [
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
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ],
                            'visible' => User::isAdmin()
                        );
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

    public function actionMass($action = 'delete')
    {
        Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = ProjectStatus::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }
}
