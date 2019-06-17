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

use app\base\RandomColor;
use app\components\TActiveForm;
use app\components\TController;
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
use yii2fullcalendar\models\Event;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\helpers\Html;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\favorite\models\Favorite;

/**
 * ProjectController implements the CRUD actions for Project model.
 */
class ProjectController extends TController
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
                            'archived',
                            'delete'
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
                            'view',
                            'update',
                            'assign',
                            'ajax',
                            'mass',
                            'calendar',
                            'tasks',
                            'delete-user',
                            'clone',
                            'close-all',
                            'mark-fixed',
                            'message',
                            'conclusion'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isManager();
                        }
                    ],
                    [
                        'actions' => [
                            'index',
                            'view',
                            'calendar',
                            'my-projects',
                            'favorite'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isUser();
                        }
                    ],
                    [
                        'actions' => [

                            'view'
                        ],
                        'allow' => true,
                        'roles' => [
                            '?',
                            '*'
                        ]
                    ]
                ]
            ]
        ];
    }

    public function actionCloseAll($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);

        $tasksQuery = Task::find()->where([
            'project_id' => $model->id,
            'state_id' => Task::STATE_UNDERREVIEW
        ]);

        $count = $tasksQuery->count();

        if ($count > 0) {
            foreach ($tasksQuery->each() as $task) {
                $task->state_id = Task::STATE_CLOSED;
                $task->save();
            }
            Yii::app()->session->setFlash('success', $count . '  task(s) have been marked closed successfully!');
        } else {
            Yii::$app->session->setFlash('info', 'No under-review tasks found for this project!');
        }

        $this->redirect($model->getUrl());
    }

    public function actionMarkFixed($id)
    {
        $model = $this->findModel($id);

        $tasksQuery = Task::find()->where([
            'project_id' => $model->id,
            'state_id' => Task::STATE_UNDERREVIEW
        ]);

        $count = $tasksQuery->count();

        if ($count > 0) {
            foreach ($tasksQuery->each() as $task) {
                $task->state_id = Task::STATE_CLOSED;
                $task->save();
            }
            $this->redirect($model->getUrl());
        } else {
            Yii::$app->session->setFlash('info', 'No under-review tasks found for this project!');
        }
    }

    public function actionArchived($id, $restore = null)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);

        if ($restore) {
            $model->is_archived = false;
        } else {
            $model->is_archived = true;
        }
        $model->updateHistory('Projected is ' . $model->is_archived ? 'Archived' : 'Unarchived');
        $model->updateAttributes([
            'is_archived'
        ]);

        $this->redirect($model->getUrl());
    }

    /**
     * Lists all Project models.
     *
     * @return mixed
     */
    public function actionCalendar()
    {
        $projects = Project::findActive();

        $events = [];
        foreach ($projects->each() as $model) {

            $event = new Event();
            $event->id = $model->id;
            $event->title = "Project" . $model . '[' . $model->getState() . ']';
            $event->url = $model->url;
            $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->planned_end_date));
            $event->backgroundColor = RandomColor::fromText($model);
            $events[] = $event;
        }

        $this->updateMenuItems();
        return $this->render('calendar', [
            'projects' => $events
        ]);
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

    public function actionMyProjects()
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('my-project', [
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

        $model = new Project();
        $model->loadDefaultValues();
        $model->state_id = Project::STATE_NSY;

        // $model->id = $old->id;

        $model->title = $old->title;

        $model->description = $old->description;

        $model->client_id = $old->client_id;

        $model->is_public = $old->is_public;

        $model->is_archived = $old->is_archived;

        $model->planned_start_date = $old->planned_start_date;

        $model->planned_end_date = $old->planned_end_date;

        $model->actual_start_date = $old->actual_start_date;

        $model->actual_end_date = $old->actual_end_date;

        $model->conclusion = $old->conclusion;

        $model->type_id = $old->type_id;
        // $model->state_id = $old->state_id
        $model->state_id = $old->state_id;

        $model->company_id = $old->company_id;

        $model->progress_id = $old->progress_id;

        $model->avg_rate = $old->avg_rate;

        $model->total_time = $old->total_time;

        $model->lead_id = $old->lead_id;

        $model->old_project_id = $old->old_project_id;

        $model->manager_id = $old->manager_id;
        // $model->created_on = $old->created_on
        $model->created_on = $old->created_on;
        // $model->created_by_id = $old->created_by_id
        $model->created_by_id = $old->created_by_id;

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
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
     * Displays a single Project tasks.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionTasks($id, $title = null)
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

        /*
         * return $this->render('tasks', [
         * 'model' => $model
         * ]);
         */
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
                throw new NotFoundHttpException('The requested client does not exist.');
            }

            $model->client_id = $id;
        }

        $model->checkRelatedData([

            'manager_id' => User::class,
            'client_id' => Client::class,
            'company_id' => Company::class,
            'type_id' => ProjectType::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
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

        $model->loadDefaultValues();

        if (isset($action) && $action == 'remove') {
            $model->removeTeam($user);
            $this->redirect([
                'view',
                'id' => $model->id
            ]);
        }
        // Find Project Team
        $subQuery = Team::find()->select('user_id')->where([
            'project_id' => $id
        ]);

        $searchModel = new \app\models\search\User();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'not',
            [
                'id' => $subQuery
            ]
        ]);
        $model->checkRelatedData([
            'project_id' => Project::class,
            'user_id' => User::class
        ]);
        $post = \yii::$app->request->post();
        if (isset($post['Team']) && isset($post['Team']['ids'])) {

            $teamIds = ($post['Team']['ids']);
            if (! empty($teamIds)) {
                \Yii::$app->response->format = 'json';
                $response['status'] = 'NOK';
                foreach ($teamIds as $teamId) {

                    $new = new Team();
                    $new->loadDefaultValues();
                    $new->project_id = $id;
                    $new->role_id = Yii::$app->user->id;
                    $new->user_id = $teamId;
                    if (! $new->save()) {
                        return $response['status'] = $new->getErrors();
                    }
                }
                $response['status'] = 'OK';
                return $response;
            }
            Yii::$app->session->setFlash('success1', 'Team successfully updated');
        }
        $this->updateMenuItems($model);
        return $this->render('assign', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel
        ]);
    }

    public function actionConclusion($id)
    {
        $model = Project::find()->where([
            'id' => $id
        ])->one();

        $tasks = $model->tasks;

        if ($tasks != null) {
            foreach ($tasks as $task) {
                if ($task->state_id != Task::STATE_CLOSED) {
                    $task->updateAttributes([
                        'state_id' => Task::STATE_CLOSED,
                        'conclusion' => "Project is Completed."
                    ]);
                }
            }
        }

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            if ($model->conclusion == null)
                $model->conclusion = "Project is Closed.";
            $model->state_id = Project::STATE_CLOSED;

            if ($model->save()) {
                $this->redirect(array(
                    'view',
                    'id' => $model->id
                ));
            }
        }
        $this->updateMenuItems($model);
        return $this->render('conclusion', [
            'model' => $model
        ]);
    }

    public function actionMessage($id = null)
    {
        $model = $this->findModel($id);
        $project_title = Html::encode($model->title);
        $model->title = null;
        $model->description = null;

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if (isset($post['Project'])) {

            if ($post['Project']['title'] == null) {
                $model->addError('title', 'Subject cannot be blank');
            }
            if ($post['Project']['description'] == null) {
                $model->addError('description', 'Message cannot be blank');
            }
            if ($post['Project']['title'] != null && $post['Project']['description'] != null) {
                $model->description = $post['Project']['description'];
                $model->title = $post['Project']['title'];
                // $view = \yii::$app->view->renderFile('@app/modules/pms/template/projectMeeting.php', [
                // 'model' => $this
                // ]);
                $view = 'projectMeeting.php';
                $subject = $id . '-' . $project_title . ': ' . $post['Project']['title'];
                $content = $id . '-' . $project_title . ': ' . $post['Project']['title'];
                $model->sendMailToTeam($subject, $content, $model, $view);
                Yii::$app->session->setFlash('success', 'Your Message has been sent!');
                $this->redirect(array(
                    'view',
                    'id' => $id
                ));
            }
        }

        return $this->render('message', [
            'model' => $model
        ]);
    }

    public function actionDeleteUser($id)
    {
        $model = $this->findModel($id);
        $model->deleteZeroHoursMembers();

        $this->redirect([
            'view',
            'id' => $model->id
        ]);
    }

    public function actionTeam()
    {
        \Yii::$app->response->format = 'json';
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

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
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

    public function actionFavorite($id)
    {
        $model = Project::findOne($id);
        Favorite::add($model);
        return $this->redirect($model->getUrl());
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
        \Yii::$app->session->setFlash('success', 'Project Cleared !!!');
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
                    $this->menu['calendar'] = [
                        'label' => '<span class="glyphicon glyphicon-calendar"></span>',
                        'title' => Yii::t('app', 'Calendar'),
                        'url' => [
                            'calendar'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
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
            case 'clone':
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
            case 'assign':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['close-all'] = [
                        'label' => '<span class="glyphicon glyphicon-remove">Close All</span>',
                        'title' => Yii::t('app', 'CloseAll'),
                        'url' => [
                            'close-all',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['release-sheet'] = [
                        'label' => '<span class="glyphicon glyphicon-plus">Release Sheet</span>',
                        'title' => Yii::t('app', 'ReleaseSheet'),
                        'url' => [
                            'release-sheet/add',
                            'id' => $model->id
                        ],
                        'visible' => User::isAdmin()
                    ];
                    $this->menu['view'] = [
                        'label' => '<span class="glyphicon glyphicon-eye-open"></span>',
                        'title' => Yii::t('app', 'View'),
                        'url' => [
                            'view',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['delete'] = [
                        'label' => '<span class="glyphicon glyphicon-trash">Delete</span>',
                        'title' => Yii::t('app', 'delete'),
                        'url' => [
                            'delete',
                            'id' => $model->id
                        ],
                        'visible' => User::isAdmin()
                    ];
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add'
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['skills'] = [
                        'label' => '<span class="glyphicon glyphicon-plus">Skills</span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'skill-project/add',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['edit'] = [
                        'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                        'title' => Yii::t('app', 'edit'),
                        'url' => [
                            'update',
                            'id' => $model->id
                        ],
                        'visible' => User::isAdmin()
                    ];
                    $this->menu['clone'] = [
                        'label' => '<span class="glyphicon glyphicon-file"></span>',
                        'title' => Yii::t('app', 'clone'),
                        'url' => [
                            'clone',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['mark-fixed'] = [
                        'label' => '<span class="glyphicon glyphicon-ok">Mark Fixed</span>',
                        'title' => Yii::t('app', 'Mark-Fixed'),
                        'url' => [
                            'mark-fixed',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['platform'] = [
                        'label' => '<span class="glyphicon glyphicon-plus">Project-Platform</span>',
                        'title' => Yii::t('app', 'Project-Platform'),
                        'url' => [
                            'platform/add',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu[] = [
                        'label' => '<span class="glyphicon glyphicon-plus">Client-Status</span>',
                        'title' => Yii::t('app', 'Client-Status'),
                        'url' => [
                            'client-status/add',
                            'id' => $model->id
                        ],
                        'visible' => User::isAdmin()
                    ];
                    $this->menu['aggrement'] = [
                        'label' => '<span class="glyphicon glyphicon-plus">Agreement</span>',
                        'title' => Yii::t('app', 'Project-Agreement'),
                        'url' => [
                            'agreement/add',
                            'id' => $model->id
                        ],
                        'visible' => User::isAdmin()
                    ];
                    $this->menu['send'] = [
                        'label' => '<span class="glyphicon glyphicon-plus">Send Message</span>',
                        'title' => Yii::t('app', 'send-message'),
                        'url' => [
                            'message',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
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

                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-file">Clone</span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );

                        $this->menu['favorite'] = [
                            'label' => '<span class="' . (($model->isFavorite) ? 'glyphicon glyphicon-star' : 'glyphicon glyphicon-star-empty') . '"></span>',
                            'title' => Yii::t('app', 'Favorite'),
                            'url' => $model->getUrl('favorite')
                            // 'visible' => User::isAdmin ()
                        ];

                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['close-all'] = [
                            'label' => '<span class="glyphicon glyphicon-ok"></span>',
                            'title' => Yii::t('app', 'CloseAll'),
                            'url' => $model->getUrl('close-all')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['archived'] = [
                            'label' => '<span class="glyphicon glyphicon-cloud"></span>',
                            'title' => Yii::t('app', 'Archived'),
                            'url' => $model->getUrl('archived')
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
