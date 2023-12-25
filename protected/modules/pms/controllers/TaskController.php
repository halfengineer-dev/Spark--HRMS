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
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\pms\models\TaskType;
use app\modules\pms\models\search\Task as TaskSearch;
use app\modules\pms\models\search\Team;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\qa\models\Issue;
use yii\data\ActiveDataProvider;
use app\components\helpers\TStringHelper;

/**
 * TaskController implements the CRUD actions for Task model.
 */
class TaskController extends TController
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
                            'index',
                            'clear',
                            'delete',
                            'mass',
                            'fix-underreview'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'clone'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=9000'
                        ]
                    ],
                    [
                        'actions' => [
                            'issue',
                            'managed-tasks',
                            'today-inreview',
                            'today-new',
                            'all-inreview',
                            'extend-timer',
                            'extend-date'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=5000'
                        ]
                    ],
                    [
                        'actions' => [
                            'update',
                            'reassign'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ],
                    [
                        'actions' => [
                            'project',
                            'pending',
                            'team-tasks',
                            'view',
                            'more',
                            'conclusion',
                            'ajax',
                            'my',
                            'add',
                            'assign-me',
                            'search',
                            'task-search',
                            'create'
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
     * Lists all Task models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TaskSearch();
        $params = Yii::$app->request->queryParams;

        $dataProvider = $searchModel->search($params);

        $dataProvider->query->andFilterWhere([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW,
                Task::STATE_UNDERREVIEW,
                Task::STATE_HOLD
                // Task::STATE_FIXED,
                // Task::STATE_CLOSED
            ]
        ]);

        $this->updateMenuItems($searchModel);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionManagedTasks()
    {
        $user = \Yii::$app->user->identity;
        $managedProject = $user->getProjectsManagedActive()->select('id');
        $searchModel = new TaskSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            'project_id',
            $managedProject
        ]);
        $dataProvider->query->andFilterWhere([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW,
                Task::STATE_UNDERREVIEW,
                Task::STATE_HOLD
                // Task::STATE_FIXED,
                // Task::STATE_CLOSED
            ]
        ]);
        $this->updateMenuItems();
        return $this->render('managed-tasks', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionTodayInreview($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $searchModel = new TaskSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);

        $dataProvider->query->andWhere([
            'like',
            'end_date',
            $date
        ])->andWhere([
            'in',
            't.state_id',
            [
                Task::STATE_UNDERREVIEW
            ]
        ]);
        $this->updateMenuItems();
        return $this->render('today-inreview', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionTodayNew($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $searchModel = new TaskSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);

        $dataProvider->query->andWhere([
            'like',
            't.created_on',
            $date
        ]);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionAllInreview()
    {
        $searchModel = new TaskSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                Task::STATE_UNDERREVIEW
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('today-inreview', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionProject($id, $bugs = null)
    {
        $searchModel = new TaskSearch();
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
            $params['Task']['project_id'] = $project->id;
        }
        $dataProvider = $searchModel->search($params);

        if (! is_null($bugs) && is_numeric($bugs)) {
            $dataProvider->query->andWhere([
                't.type_id' => Task::TYPE_ISSUE
            ]);
        }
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

    public function actionMy()
    {
        $searchModel = new TaskSearch();
        $params = Yii::$app->request->queryParams;

        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);

        $dataProvider->query->andWhere([
            'assign_to_id' => Yii::$app->user->id
        ]);

        $dataProvider->query->andFilterWhere([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW,
                Task::STATE_UNDERREVIEW,
                Task::STATE_HOLD
                // Task::STATE_FIXED,
                // Task::STATE_CLOSED
            ]
        ]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionPending()
    {
        $searchModel = new TaskSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionTeamTasks()
    {
        $user = \Yii::$app->user->identity;
        $managedProject = $user->getProjectsManagedActive()->select('id');
        $searchModel = new TaskSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            't.state_id',
            [
                Task::STATE_INPROGRESS,
                Task::STATE_NEW,
                Task::STATE_ASSIGNED
            ]
        ])->andWhere([
            'in',
            'project_id',
            $managedProject
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionReassign($id, $assign_to_id = null)
    {
        $model = $this->findModel($id);
        if ($model->state_id == Task::STATE_CLOSED) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to Reassign Close Task.'));
        }
        $project = $model->project;
        if (is_null($project)) {
            throw new NotFoundHttpException('The requested project does not exist.');
        }
        if (! $project->isActive()) {
            throw new NotFoundHttpException('The requested Project is not in a valid state.');
        }
        if (! $project->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }

        // $oldEndDate = strtotime($model->planned_end_date);
        // $currentDate = strtotime(date('Y-m-d'));

        // if ($oldEndDate < $currentDate) {
        // $model->planned_end_date = date('Y-m-d', strtotime('+1 day'));
        // }
        if ($assign_to_id) {
            $user = User::findOne($assign_to_id);
            if ($user && $user->isActive()) {
                $model->project->addTeam($user);

                $model->assign_to_id = $assign_to_id;
                if ($model->state_id == Task::STATE_NEW) {
                    $model->state_id = Task::STATE_ASSIGNED;
                }

                if ($model->save()) {
                    return $this->redirect($model->getUrl());
                }
            }
        }
        $model->old_assign_to_id = $model->assign_to_id;
        $searchModel = new Team();

        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'project_id' => $project->id,
            'u.state_id' => User::STATE_ACTIVE
        ]);

        $this->updateMenuItems();
        return $this->render('reassign', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Task model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $message = "";
        if ($model->git_commit_required && $model->commits == null) {
            if ($model->actual_time != null)
                $message = '** Work Has Done But No Commit Is There';
        }
        return $this->render('view', [
            'model' => $model,
            'message' => $message
        ]);
    }

    public function actionTaskSearch($value)
    {
        $results = [];
        \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $results = [];
        $response = [];
        $query = Task::find();

        $query->where([
            'like',
            'title',
            $value
        ])->limit(50);

        foreach ($query->each() as $data) {
            $results[] = $data['title'];
        }

        if (! empty($data)) {
            $response['status'] = 'OK';
            $response['data'] = $results;
        }

        return $response;
    }

    public function actionSearch($id, $m = null, $ticket_id = null, $type = 1, $bug = null)
    {
        if (is_numeric($id)) {

            $project = Project::findOne($id);
        }

        if (is_numeric($m)) {

            $milestone = Milestone::findOne($m);
            if ($milestone == null) {
                throw new NotFoundHttpException('The requested milestone does not exist.');
            }

            if (! $milestone->isActive()) {
                throw new NotFoundHttpException('The requested milestone not active');
            }

            $project = $milestone->project;
        }

        if (! is_numeric($id) || $project == null) {
            throw new NotFoundHttpException('The requested Project does not exist.');
        }
        if (! $project->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if (! $project->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to create task as project is not active'));
        }
        /*
         * if ($project->track_budget && $project->nextReleaseCount() == 0) {
         * throw new HttpException(403, Yii::t('app', 'You are not allowed to create task without next release plan'));
         * }
         */
        if ($project->track_budget && $project->getProjectReportsInLast15Days()->count() == 0) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to create task without project report'));
        }

        if ($project->is_lock) {
            throw new HttpException(403, Yii::t('app', 'Project is locked'));
        }

        $searchModel = new TaskSearch();
        $params = Yii::$app->request->queryParams;

        $dataProvider = $searchModel->search($params, true);

        return $this->render('search', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'id' => $id,
            'm' => $m,
            'ticket_id' => $ticket_id,
            'type' => $type,
            'bug' => $bug
        ]);
    }

    /**
     * Creates a new Task model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id, $m = null, $ticket_id = null, $type = 1, $bug = null, $q = null)
    {
        $model = new Task();
        $model->loadDefaultValues();
        $model->scenario = "add";
        $model->state_id = Task::STATE_NEW;
        $model->planned_start_date = date('Y-m-d H:i:s');
        $model->planned_end_date = date('Y-m-d H:i:s', strtotime("+1 day"));
        $model->platform_id = 1;

        $model->type_id = $type;

        if (is_numeric($id)) {

            $project = Project::findOne($id);

            if (! $project->git_enabled) {
                $model->type_id = 6;
            }
        }

        if ($q) {
            $model->title = $q;
        }
        if (is_numeric($m)) {

            $milestone = Milestone::findOne($m);
            if ($milestone == null) {
                throw new NotFoundHttpException('The requested milestone does not exist.');
            }

            if (! $milestone->isActive()) {
                throw new NotFoundHttpException('The requested milestone not active');
            }

            $model->milestone_id = $milestone->id;
            $model->project_id = $milestone->project_id;
            $project = $milestone->project;
        }

        if (! is_numeric($id) || $project == null) {
            throw new NotFoundHttpException('The requested Project does not exist.');
        }
        if (! $project->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if (! $project->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to create task as project is not active'));
        }
        /*
         * if ($project->track_budget && $project->nextReleaseCount() == 0) {
         * throw new HttpException(403, Yii::t('app', 'You are not allowed to create task without next release plan'));
         * }
         */
        if ($project->track_budget && $project->getProjectReportsInLast15Days()->count() == 0) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to create task without project report'));
        }

        if ($project->is_lock) {
            throw new HttpException(403, Yii::t('app', 'Project is locked'));
        }

        $model->git_commit_required = $project->git_enabled;

        $model->project_id = $project->id;
        $model->assign_to_id = $project->manager_id;

        if ($ticket_id != null) {
            $ticket = Ticket::findOne($ticket_id);
            if ($ticket == null) {
                throw new NotFoundHttpException('The requested Ticket does not exist.');
            }
            $model->title = $ticket->title;
            $model->description = $ticket->description;
        }

        if ($bug != null) {
            $issue = Issue::findOne($bug);
            if ($issue == null) {
                throw new NotFoundHttpException('The requested Issue does not exist.');
            }
            if (! User::hasRankGreaterThan(1000)) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to do this'));
            }
            if ($issue->state_id == Issue::STATE_DISCARD) {
                throw new HttpException(403, Yii::t('app', 'Discarded bug cannot be converted to task.'));
            }
            $model->title = $issue->title;

            $model->description = $issue->description;
            if (! empty($issue->getFiles()))
                foreach ($issue->getFiles()->each() as $file) {
                    $model->description .= $file->linkify();
                }
            $model->test_request_id = $issue->test_request_id;
            $model->project_id = $issue->testRequest->project->id;
            $model->type_id = 0;
            $issue->state_id = Issue::STATE_ACCEPTED;
            $issue->save();
        }

        $model->checkRelatedData([
            'assign_to_id' => User::class,
            'created_by_id' => User::class,
            'project_id' => Project::class,
            'type_id' => TaskType::class
        ]);
        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {

            $model->actual_time = isset($post['Task']['actual_time']) ? $post['Task']['actual_time'] : '0';
            $model->estimated_time = strtotime($post['Task']['estimated_time']) - strtotime('TODAY');

            if ($model->save()) {

                return $this->redirect($model->getUrl('reassign'));
            }
        }

        if ($bug) {
            $this->updateMenuItems();
            return $this->render('select', [
                'model' => $model,
                'issue' => $issue
            ]);
        }

        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Task model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = 'update';
        if (! User::isAdmin() && $model->state_id >= Task::STATE_INPROGRESS) {
            throw new HttpException(403, Yii::t('app', 'You cannot update it in current state.'));
        }
        $model->estimated_time = gmdate('H:i', $model->estimated_time);
        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            if (isset($post['Task']['estimated_time'])) {
                $model->estimated_time = Task::getSeconds($post['Task']['estimated_time']);
            }
            if ($model->save()) {

                if ($model->project_id != $model->oldAttributes['project_id']) {
                    $model->project->addTeam($model->assign_to_id);
                }

                return $this->redirect($model->getUrl());
            }
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    public function actionFixUnderreview($id)
    {
        $query = Task::find()->where([
            'project_id' => $id,
            'state_id' => Task::STATE_UNDERREVIEW
        ]);
        foreach ($query->each() as $model) {
            $model->state_id = Task::STATE_FIXED;
            $model->updateAttributes([
                'state_id'
            ]);
        }
        Yii::$app->session->setFlash('success', 'All underreview task move to state fix');
        $this->redirect([
            '/pms/project/view',
            'id' => $id
        ]);
    }

    public function actionExtendTimer($id, $time = Task::FIFTEEN)
    {
        $model = $this->findModel($id);
        $project = $model->project;

        if (! $project->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if (! $project->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to create task as project is not active'));
        }
        if (! $model->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if (! $model->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to update task'));
        }

        $model->estimated_time += $time * 60;
        if ($model->save()) {
            \Yii::$app->session->setFlash('info', "$time minutes added to estimated time");
        }

        $this->redirect(\Yii::$app->request->referrer);
    }

    /**
     * Clone an existing Task model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        if ($old->project) {
            $project = $old->project;
            if ($project == null) {
                throw new NotFoundHttpException('The requested Project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            if (! $project->isActive()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to create task as project is not active'));
            }
            if ($project->track_budget && $project->nextReleaseCount() == 0) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to create task without next release plan'));
            }
            if ($project->track_budget && $project->getProjectReportsInLast15Days()->count() == 0) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to create task without project report'));
            }
        }
        if ($project->is_lock) {
            throw new HttpException(403, Yii::t('app', 'Project is locked'));
        }
        $model = new Task();
        $model->loadDefaultValues();
        $model->state_id = Task::STATE_NEW;

        $model->title = $old->title;

        $model->description = $old->description;

        $model->project_id = $old->project_id;
        $model->assign_to_id = $old->assign_to_id;

        $model->type_id = $old->type_id;

        $model->platform_id = $old->platform_id;

        $model->test_request_id = $old->test_request_id;

        $model->milestone_id = $old->milestone_id;

        $model->duplicate_id = $old->duplicate_id;

        $model->priority_id = $old->priority_id;

        $model->planned_start_date = $old->planned_start_date;
        $model->planned_end_date = $old->planned_end_date;

        $model->git_commit_required = $old->git_commit_required;
        if (strtotime($model->planned_end_date) < time()) {

            $model->planned_start_date = date('Y-m-d');
            $model->planned_end_date = date('Y-m-d', strtotime('+1 day'));
        }
        $model->estimated_time = gmdate('H:i', $old->estimated_time);

        $model->actual_time = 0;

        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if (isset($post['Task']['estimated_time'])) {
                $model->estimated_time = Task::getSeconds($post['Task']['estimated_time']);
            }
            if ($model->save()) {
                return $this->redirect($model->getUrl('reassign'));
            }
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Clone an existing Task model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionCreate($id, $project_id = null, $m = null)
    {
        $old = $this->findModel($id);

        $project = Project::findOne($project_id);

        if ($project) {
            if ($project == null) {
                throw new NotFoundHttpException('The requested Project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            if (! $project->isActive()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to create task as project is not active'));
            }
            if ($project->track_budget && $project->nextReleaseCount() == 0) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to create task without next release plan'));
            }
            if ($project->track_budget && $project->getProjectReportsInLast15Days()->count() == 0) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to create task without project report'));
            }
        }

        if ($project->is_lock) {
            throw new HttpException(403, Yii::t('app', 'Project is locked'));
        }

        $model = new Task();
        $model->loadDefaultValues();

        if (is_numeric($m)) {

            $milestone = Milestone::findOne($m);

            if ($milestone == null) {
                throw new NotFoundHttpException('The requested milestone does not exist.');
            }

            if (! $milestone->isActive()) {
                throw new NotFoundHttpException('The requested milestone not active');
            }

            $model->milestone_id = $milestone->id;
            $model->project_id = $milestone->project_id;
            $project = $milestone->project;
        }

        $model->state_id = Task::STATE_NEW;

        $model->title = $old->title;

        $model->description = $old->description;

        $model->project_id = $project->id;
        $model->assign_to_id = $old->assign_to_id;

        $model->type_id = $old->type_id;

        $model->platform_id = $old->platform_id;

        $model->test_request_id = $old->test_request_id;

        $model->duplicate_id = $old->duplicate_id;

        $model->priority_id = $old->priority_id;

        $model->planned_start_date = $old->planned_start_date;
        $model->planned_end_date = $old->planned_end_date;

        $model->git_commit_required = $old->git_commit_required;
        if (empty($model->planned_end_date)  || strtotime($model->planned_end_date) < time()) {

            $model->planned_start_date = date('Y-m-d');
            $model->planned_end_date = date('Y-m-d', strtotime('+1 day'));
        }
        $model->estimated_time = gmdate('H:i', $old->estimated_time);

        $model->actual_time = 0;

        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if (isset($post['Task']['estimated_time'])) {
                $model->estimated_time = Task::getSeconds($post['Task']['estimated_time']);
            }
            if ($model->save()) {
                return $this->redirect($model->getUrl('reassign'));
            }
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Task model.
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

    public function actionMass($action = 'delete')
    {
        Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Task::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Truncate an existing Task model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Task::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Task::truncate();
        }
        Yii::$app->session->setFlash('success', 'Task Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionExtendDate($id, $day = 0)
    {
        $model = $this->findModel($id);
        $project = $model->project;

        if (! $project->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if (! $project->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to create task as project is not active'));
        }
        if (! $model->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if (! $model->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to update task'));
        }

        $day = $day == 1 ? 1 : - 1;

        $dateTimeUpdated = strtotime($day . ' days', strtotime($model->planned_end_date));

        $model->planned_end_date = date('Y-m-d', $dateTimeUpdated);
//         if (! $model->validate()) {
//             $dateTimeUpdated = strtotime($day . ' days', strtotime($model->planned_start_date));
//             $model->planned_start_date = date('Y-m-d', $dateTimeUpdated);
//         }
        if ($model->save()) {
            \Yii::$app->session->setFlash('info', "$day days added to planned end date");
        } else {
            \Yii::$app->session->setFlash('info', "$day days not added to planned end date");
        }

        $this->redirect(\Yii::$app->request->referrer);
    }

    /**
     * Finds the Task model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Task the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Task::findOne($id)) !== null) {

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
            case 'managed-tasks':
            case 'today-inreview':
            case 'my':
            case 'index':
                {
                    if (isset($model->project_id) && $model->project) {
                        $this->menu['close-all'] = [
                            'label' => '<span class="glyphicon glyphicon-ok"></span>',
                            'title' => Yii::t('app', 'CloseAll'),
                            'url' => $model->project->getUrl('close-all'),
                            'visible' => User::hasRole("Project Coordinator")
                        ];
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>',
                            'title' => Yii::t('app', 'Add'),
                            'url' => [
                                'search',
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

                        if (isset($model->project_id)) {
                            $this->menu['add'] = [
                                'label' => '<span class="glyphicon glyphicon-plus "></span>',
                                'title' => Yii::t('app', 'Add'),
                                'url' => [
                                    'add',
                                    'id' => $model->project_id,
                                    'm' => $model->milestone_id
                                ]
                                // 'visible' => User::isAdmin ()
                            ];
                            $this->menu['extend-fifteen'] = [
                                'label' => '<span class="glyphicon glyphicon-time">15+</span>',
                                'title' => Yii::t('app', 'Add 15 Minutes'),
                                'url' => [
                                    'extend-timer',
                                    'id' => $model->id,
                                    'time' => Task::FIFTEEN
                                ]
                                // 'visible' => User::isAdmin ()
                            ];
                            $this->menu['extend-thirty'] = [
                                'label' => '<span class="glyphicon glyphicon-time ">30+</span>',
                                'title' => Yii::t('app', 'Add 30 Minutes'),
                                'url' => [
                                    'extend-timer',
                                    'id' => $model->id,
                                    'time' => Task::THIRTY
                                ]
                                // 'visible' => User::isAdmin ()
                            ];
                            $this->menu['extend-date'] = [
                                'label' => '<span class="glyphicon glyphicon-time ">1+</span>',
                                'title' => Yii::t('app', 'Add 1 day'),
                                'url' => [
                                    'extend-date',
                                    'id' => $model->id,
                                    'day' => 1
                                ]
                                // 'visible' => User::isAdmin ()
                            ];
                            $this->menu['extend-date-1'] = [
                                'label' => '<span class="glyphicon glyphicon-time ">-1</span>',
                                'title' => Yii::t('app', 'decrease 1 day'),
                                'url' => [
                                    'extend-date',
                                    'id' => $model->id,
                                    'day' => 0
                                ]
                                // 'visible' => User::isAdmin ()
                            ];
                        }
                        $this->menu['assign-me'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span> AssignMe',
                            'title' => Yii::t('app', 'Assign to me'),
                            'url' => $model->getUrl('assign-me')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['reassign'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span> AssignOthers',
                            'title' => Yii::t('app', 'Reassign'),
                            'url' => $model->getUrl('reassign')
                        ];

                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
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

    public function actionConclusion($id)
    {
        $model = $this->findModel($id);
        $model->scenario = "conclusion";
        $model->loadDefaultValues();
        $model->actual_time = gmdate('H:i', $model->actual_time);
        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->state_id = Task::STATE_UNDERREVIEW;
            $model->actual_time = strtotime($model->actual_time) - strtotime("TODAY");
            if ($model->actual_time > 2 * $model->getOldAttribute('actual_time')) {
                $model->addError('actual_time', 'Increasing actual time not allowed');
            }
            if (! $model->hasErrors() && $model->save()) {
                $model->updateHistory('Marked in-Review');
                return $this->redirect($model->getUrl());
            }
        }

        return $this->render('conclusion', [
            'model' => $model
        ]);
    }

    public function actionAssignMe($id)
    {
        $model = $this->findModel($id);
        $model->assign_to_id = Yii::$app->user->id;
        if ($model->save()) {
            \Yii::$app->session->setFlash('success', 'Task assign successfully!!!');
            return $this->redirect($model->getUrl());
        } else {
            \Yii::$app->session->setFlash('error', 'Error while assigning task to yourself!!!');
        }
    }
}
