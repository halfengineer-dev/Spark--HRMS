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
use app\models\File;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\pms\models\Client;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectType;
use app\modules\pms\models\Task;
use app\modules\pms\models\Team;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\pms\models\search\Task as TaskSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\helpers\Url;
use app\modules\pms\models\Milestone;
use app\modules\videocall\models\Session;

/**
 * ProjectController implements the CRUD actions for Project model.

 */
class ProjectController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class
                ],
                'rules' => [
                    [
                        'actions' => [
                            'clear',
                            'delete',
                            'archive',
                            'unarchive',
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
                            'index',
                            'add',
                            'update',
                            'tasks',
                            'clone',
                            'conclusion',
                            'high-priority',
                            'priority',
                            'unlock',
                            'client',
                            'close-all'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=9000'
                        ]
                    ],
                    [
                        'actions' => [

                            'assign',
                            'delete-user',
                            'message',
                            'git-sync'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ],
                    [
                        'actions' => [
                            'view',
                            'ajax',
                            'my',
                            'managed',
                            'pending'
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
     * Displays a single Project model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionPriority($id)
    {
        $model = $this->findModel($id);

        $model->priority_id = ($model->priority_id == Project::PRIORITY_HIGH) ? Project::PRIORITY_MEDIUM : Project::PRIORITY_HIGH;

        $model->updateAttributes([
            'priority_id'
        ]);
        \Yii::$app->session->setFlash('info', 'Project priority updated Successfully');
        $this->redirect($model->getUrl());
    }

    public function actionUnlock($id)
    {
        $model = $this->findModel($id);

        $model->is_lock = ($model->is_lock) ? Project::IS_UNLOCK : Project::IS_LOCK;
        if (! $model->save()) {
            \Yii::$app->session->setFlash('info', 'NOt updated. ' . $model->getErrorsString());
        } else {
            $msg = "Project : ";
            $msg .= ($model->is_lock) ? "Locked" : "Unlocked";
            $model->updateHistory($msg);
            \Yii::$app->session->setFlash('info', $msg);
        }

        $this->redirect($model->getUrl());
    }

    public function actionCloseAll($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);

        $tasksQuery = $model->getTasks()->andWhere([
            'state_id' => Task::STATE_UNDERREVIEW
        ]);

        $count = $tasksQuery->count();

        if ($count > 0) {
            foreach ($tasksQuery->each() as $task) {
                $task->state_id = Task::STATE_CLOSED;
                if (! $task->save(false)) {
                    $count --;
                }
            }
            Yii::$app->session->setFlash('success', $count . '  task(s) have been marked closed successfully!');
        } else {
            Yii::$app->session->setFlash('info', 'No under-review tasks found for this project!');
        }

        $this->redirect($model->getUrl());
    }

    public function actionUnarchive($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $model->is_archived = 0;
        $model->updateAttributes([
            'is_archived'
        ]);

        $this->redirect($model->getUrl());
    }

    public function actionArchive($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $model->is_archived = 1;
        $model->updateAttributes([
            'is_archived'
        ]);
        /*
         * if ($model->archive()) {
         * $model->updateHistory('Projected is ' . $model->is_archived ? 'Archived' : 'Unarchived');
         * }
         */

        $this->redirect($model->getUrl());
    }

    /**
     * Lists all Project models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Project models.
     *
     * @return mixed
     */
    public function actionClient($id)
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if (is_numeric($id)) {
            $client = Client::findOne($id);
            if (is_null($client)) {
                throw new NotFoundHttpException('The requested client does not exist.');
            }

            $dataProvider->query->andWhere([
                'c.id' => $client->id
            ]);
        }

        $this->updateMenuItems($client);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionMy()
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'in',
            't.id',
            Team::myProjects()
        ]);
        return $this->render('my-project', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionManaged()
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'manager_id' => Yii::$app->user->id
        ]);
        return $this->render('managed-project', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Project models.
     *
     * @return mixed
     */
    public function actionHighPriority()
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'in',
            't.priority_id',
            [
                Project::PRIORITY_HIGH
            ]
        ]);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Project model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id, $title = null)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Clone an existing Project model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);
        $projectTask = $old->getTasks();
        $projectTask->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_NEW,
                Task::STATE_INPROGRESS,
                Task::STATE_ASSIGNED
            ]
        ]);

        $model = new Project();
        $model->loadDefaultValues();
        $model->state_id = Project::STATE_PLAN;

        $model->title = $old->title;

        $model->description = $old->description;

        $model->client_id = $old->client_id;

        $model->is_public = $old->is_public;

        $model->is_archived = $old->is_archived;

        $model->manager_id = Yii::$app->user->id;
        $model->progress_id = 0;
        $model->planned_start_date = date('Y-m-d');
        $model->planned_end_date = date('Y-m-d', strtotime("+15 day"));
        $model->type_id = $old->type_id;
        $model->company_id = $old->company_id;
        $model->old_project_id = $old->id;

        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if ($model->save()) {

                if ($model->transfer_task) {
                    $oldMilestone = $old->getMilestones()
                        ->orderBy('id')
                        ->one();
                    if ($oldMilestone) {

                        $milestone = new Milestone();
                        $milestone->setAttributes($oldMilestone->attributes);
                        $milestone->title = $oldMilestone->title;
                        $milestone->description = $oldMilestone->description;
                        $milestone->code = 1;
                        $milestone->project_id = $model->id;
                        $milestone->planned_start_date = date('Y-m-d');
                        $milestone->planned_end_date = date('Y-m-d', strtotime('+1 month'));
                        $milestone->state_id = Milestone::STATE_NSY;
                        $milestone->type_id = 0;
                        $milestone->is_extended = 1;
                        $milestone->created_on = date('Y-m-d H:i:s');
                        $milestone->save();
                    }
                    $transfered = 0;
                    foreach ($projectTask->each() as $task) {
                        self::log($task . ' transfering to new project');
                        $task->project_id = $model->id;
                        $task->milestone_id = $milestone->id;
                        if ($task->save()) {
                            $model->addTeam($task->assignTo);
                        }
                        $transfered ++;
                    }
                    Yii::$app->session->setFlash('success', $transfered . 'Tasks successfully updated');
                }
                return $this->redirect($model->getUrl());
            }
        }
        $searchModel = new TaskSearch();

        $dataProvider = new ActiveDataProvider([
            'query' => $projectTask,
            'sort' => [
                'defaultOrder' => [
                    'state_id' => SORT_ASC
                ]
            ]
        ]);
        $this->updateMenuItems($model);
        return $this->render('clone', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Project tasks.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionTasks($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);

        $searchModel = new TaskSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andFilterWhere([
            'project_id' => $model->id
        ]);
        $this->updateMenuItems();
        return $this->render('/task/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Creates a new Project model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id = null)
    {
        $model = new Project();
        $model->loadDefaultValues();
        $model->state_id = Project::STATE_NSY;
        $model->type_id = 1;
        $model->manager_id = Yii::$app->user->id;
        $model->progress_id = 0;
        $model->planned_start_date = date('Y-m-d');
        $model->planned_end_date = date('Y-m-d', strtotime("+15 day"));
        if (is_numeric($id)) {
            $user = Client::findOne($id);
            if ($user == null) {
                throw new NotFoundHttpException('The requested project does not exist.');
            }

            $model->client_id = $id;
        }

        $model->checkRelatedData([

            'manager_id' => User::class,
            'client_id' => Client::class,
            'company_id' => Company::class,
            'type_id' => ProjectType::class
        ]);
        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            $model->addOwner();
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    public function actionAssign($id, $action = null, $user = null)
    {
        $model = $this->findModel($id);
        if (! $model->isActive()) {
            throw new HttpException(403, Yii::t('app', 'project state not valid.'));
        }
        if ($model->is_lock && ! User::hasRankGreaterThan(9000)) {
            throw new HttpException(403, Yii::t('app', 'Project is locked'));
        }
        if (isset($action) && $action == 'add') {
            $user = User::findOne($user);
            if ($user && $user->isActive()) {
                $model->addTeam($user);
            }
            return $this->redirect($model->getUrl('view', [
                'id' => $model->id,
                'tab' => 4
            ]));
        }
        if (isset($action) && $action == 'remove') {
            $model->removeTeam($user);
            return $this->redirect($model->getUrl('view', [
                'id' => $model->id,
                'tab' => 4
            ]));
        }
        // Find Project Team
        $subQuery = Team::find()->select('user_id')->where([
            'project_id' => $id
        ]);

        $searchModel = new \app\models\search\User();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        $dataProvider->query->joinWith('role as r');
        $dataProvider->query->andWhere([
            'not in',
            'r.rank_id',
            [
                1
            ]
        ]);
        $dataProvider->query->andWhere([
            'not',
            [
                'u.id' => $subQuery
            ]
        ]);
        // $dataProvider->query->joinWith('tasks as t');
        // $dataProvider->query->select(['*','COUNT(t.id) as c']);
        // $dataProvider->query->andWhere([
        // 'in',
        // 't.state_id',
        // [
        // Task::STATE_ASSIGNED,
        // Task::STATE_INPROGRESS,
        // Task::STATE_NEW
        // ]
        // ]);
        // $dataProvider->query->orderBy('c ASC');
        // $dataProvider->sort = false;

        $post = Yii::$app->request->post();
        if (isset($post['Team']) && isset($post['Team']['ids'])) {

            $teamIds = ($post['Team']['ids']);
            if (! empty($teamIds)) {
                Yii::$app->response->format = 'json';
                $response['status'] = 'NOK';
                foreach ($teamIds as $teamId) {
                    $user = User::findOne($teamId);
                    if ($user && $user->isActive()) {
                        $model->addTeam($user);
                    }
                }
                $response['status'] = 'OK';
                return $response;
            }
            Yii::$app->session->setFlash('success', 'Team successfully updated');
        }
        $this->updateMenuItems($model);
        return $this->render('assign', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);
    }

    /**
     * Add team user on Git
     *
     * @param integer $id
     * @return mixed
     */
    public function actionGitSync($id)
    {
        $model = $this->findModel($id);
        if (! $model) {

            throw new NotFoundHttpException('The requested project does not exist.');
        }
        if (! $model->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if (! $model->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        foreach ($model->teams as $team) {
            if ($team->user->isActive()) {
                $team->gitAddUser();
            } else {
                $team->gitRemoveUser();
                $team->delete();
            }
        }
        return $this->redirect($model->getUrl());
    }

    public function actionConclusion($id)
    {
        $model = $this->findModel($id);

        foreach ($model->tasks as $task) {
            if ($task->state_id != Task::STATE_CLOSED) {
                $task->updateAttributes([
                    'state_id' => Task::STATE_CLOSED,
                    'conclusion' => "Project is Completed."
                ]);
            }
        }

        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            if ($model->conclusion == null) {
                $model->conclusion = "Project is Closed.";
            }
            $model->state_id = Project::STATE_CLOSED;

            if ($model->save()) {
                $model->updateHistory('Marked Closed');
                return $this->redirect($model->getUrl());
            }
        }
        $this->updateMenuItems($model);
        return $this->render('conclusion', [
            'model' => $model
        ]);
    }

    public function actionMessage($id)
    {
        $model = $this->findModel($id);
        $project_title = Html::encode($model->title);
        $model->title = null;
        $model->description = null;

        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->validate()) {
            $view = "@app/modules/pms/template/project-meeting.php";
            $subject = $id . '-' . $project_title . ': ' . $post['Project']['title'];
            $model->teamMail($subject, $model, $view);
            Yii::$app->session->setFlash('success', 'Your Message has been sent!');
            return $this->redirect($model->getUrl());
        }

        return $this->render('message', [
            'model' => $model
        ]);
    }

    public function actionDeleteUser($id)
    {
        $model = $this->findModel($id);
        $model->deleteZeroHoursMembers();

        return $this->redirect($model->getUrl());
    }

    public function actionTeam()
    {
        Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $Ids = Yii::$app->request->post('ids');
        $projectId = Yii::$app->request->post('pId');

        $selected = Team::find()->where([
            'project_id' => $projectId
        ])->all();

        $already_there = array();
        foreach ($selected as $user) {
            if (in_array($user->user_id, $Ids))
                $already_there[] = $user->user_id;
        }
        $items = array_diff($Ids, $already_there);
        foreach ($items as $Id) {
            $model = User::find()->where([
                'id' => $Id
            ])->one();
            $projectTeam = new Team();
            $projectTeam->user_id = $model->id;
            $projectTeam->role_id = $model->role_id;
            $projectTeam->project_id = $projectId;
            if (! $projectTeam->save()) {
                return $response['status'] = $projectTeam->getErrors();
            }
        }
        $response['status'] = 'OK';
        return $response;
    }

    /**
     * Updates an existing Project model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            if ($_FILES)
                File::UploadFiles($model, 'files');
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Project model.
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
            if (Yii::$app->request->isAjax) {
                return true;
            }
            return $this->redirect([
                'index'
            ]);
        }
        return $this->render('delete', [
            'model' => $model
        ]);
    }

    public function actionMass($action = 'delete')
    {
        Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $status = Project::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Truncate an existing Project model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Project::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Project::truncate();
        }
        Yii::$app->session->setFlash('success', 'Project Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Project model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Project the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Project::findOne($id)) !== null) {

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
            case 'index':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::hasRole("Project Coordinator")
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
                        ],
                        'visible' => User::hasRole("Project Coordinator")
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
            case 'client':
                {
                    if ($model != null) {
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>',
                            'title' => Yii::t('app', 'add'),
                            'url' => [
                                'add',
                                'id' => $model->id
                            ],
                            'visible' => User::hasRole("Project Coordinator")
                        ];
                    }
                }
                break;
            case 'clone':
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
            case 'assign':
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
                        $this->menu['chat'] = [
                            'label' => '<i class="fa fa-inbox"></i>',
                            'title' => Yii::t('app', 'chat'),
                            'url' => Url::toRoute([
                                '/chat/channel/add',
                                'id' => $model->id
                            ])
                        ];
                        $this->menu['priority'] = [
                            'label' => ($model->priority_id == Project::PRIORITY_MEDIUM) ? '<i class="fa-solid fa-arrow-up-right-dots"></i>' : '<i class="fa-solid fa-arrows-left-right-to-line"></i>',
                            'title' => ($model->priority_id == Project::PRIORITY_MEDIUM) ? Yii::t('app', 'High') : Yii::t('app', 'Medium'),
                            'url' => [
                                'priority',
                                'id' => $model->id
                            ],
                            'visible' => User::hasRankGreaterThan(9000)
                        ];
                        $this->menu['unlock'] = [
                            'label' => ($model->is_lock) ? '<i class="fa fa-unlock"></i>' : '<i class="fa fa-lock"></i>',
                            'title' => ($model->is_lock) ? Yii::t('app', 'Unlock') : Yii::t('app', 'Lock'),
                            'url' => [
                                'unlock',
                                'id' => $model->id
                            ],
                            'visible' => User::hasRankGreaterThan(9000)
                        ];
                        $this->menu['calendar'] = [
                            'label' => '<i class="fa fa-calendar"></i>',
                            'title' => Yii::t('app', 'Calendar'),
                            'url' => Url::toRoute([
                                'calendar/index',
                                'id' => $model->id
                            ])
                            // 'visible' => User::hasRole("Project Coordinator")
                        ];
                        $this->menu['clone'] = [
                            'label' => '<i class="fa fa-clone"></i>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ],
                            'visible' => User::hasRole("Project Coordinator")
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasRole("Project Coordinator")
                        ];
                        $this->menu['close-all'] = [
                            'label' => '<span class="glyphicon glyphicon-ok"></span>',
                            'title' => Yii::t('app', 'CloseAll'),
                            'url' => $model->getUrl('close-all'),
                            'visible' => User::hasRole("Project Coordinator")
                        ];
                        $this->menu['archive'] = [
                            'label' => '<span class="glyphicon glyphicon-triangle-bottom"></span>',
                            'title' => Yii::t('app', 'Archive'),
                            'url' => $model->getUrl('archive'),
                            'visible' => User::isAdmin()
                        ];
                        $this->menu['view'] = [
                            'label' => '<span class="glyphicon glyphicon-triangle-top"></span>',
                            'title' => Yii::t('app', 'UnArchive'),
                            'url' => [
                                'view',
                                'id' => $model->id,
                                'hide-cost' => 1
                            ]
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::isAdmin()
                        ];
                    }
                }
        }
    }

    public function actionSearch($q)
    {
        $searchModel = new Project();

        if (is_numeric($q)) {
            if (($model = Project::findOne($q)) !== null) {
                return $this->redirect([
                    'view',
                    'id' => $q
                ]);
            }
        }
        $query = Project::find();
        $query->orFilterWhere([
            'like',
            'id',
            $q
        ])->orFilterWhere([
            'like',
            'title',
            $q
        ]);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
}
