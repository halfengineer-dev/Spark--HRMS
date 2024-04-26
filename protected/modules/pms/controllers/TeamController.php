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
use app\models\search\User as UserSearchModel;
use app\models\search\UserStatus as UserStatusModel;
use app\modules\pms\models\Project;
use app\modules\pms\models\Team;
use app\modules\pms\models\search\ProjectStatus as ProjectStatusSearch;
use app\modules\pms\models\search\Team as TeamSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;
use app\components\helpers\TArrayHelper;

/**
 * TeamController implements the CRUD actions for Team model.
 */
class TeamController extends TController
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
                            'add',
                            'update',
                            'clone'
                        ],
                        'allow' => true,
                        'roles' => [
                            '1',
                            '2',
                            '3',
                            '8',
                            '5'
                        ]
                    ],
                    [
                        'actions' => [
                            'todo-all'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=5000'
                        ]
                    ],
                    [
                        'actions' => [
                            'index',
                            'project',
                            'view',
                            'ajax',
                            'project-status',
                            'user-status',
                            'todo',
                            'send',
                            'optimize',
                            'optimize-all'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ],
                    [
                        'actions' => [
                            'my-todo'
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
     * Lists all Team models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new TeamSearch();
        $params = Yii::$app->request->queryParams;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if (is_null($project)) {
                throw new NotFoundHttpException('The requested project does not exist.');
            }
            if (! $project->isActive()) {
                throw new NotFoundHttpException('The requested Project is not in a valid state.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $searchModel->project_id = $project->id;
            $params['Team']['project_id'] = $project->id;
        }

        $dataProvider = $searchModel->search($params);

        $this->updateMenuItems($searchModel);

        if (Yii::$app->request->isAjax && $id != null) {
            return $this->renderAjax('_ajax-grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Team models.
     *
     * @return mixed
     */
    public function actionProject($id, $action = null, $user = null)
    {
        $searchModel = new TeamSearch();
        $params = Yii::$app->request->queryParams;

        $project = Project::findOne($id);
        if (is_null($project)) {
            throw new NotFoundHttpException('The requested project does not exist.');
        }
        if (! $project->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        $searchModel->project_id = $project->id;
        $params['Team']['project_id'] = $project->id;

        if (isset($action) && $action == 'add') {
            $user = User::findOne($user);
            if ($user && $user->isActive()) {
                $project->addTeam($user);
            }
        }

        if (isset($action) && $action == 'remove') {
            $project->removeTeam($user);
        }

        $dataProvider = $searchModel->search($params);

        if (Yii::$app->request->isAjax) {
            $this->updateMenuItems($searchModel);
            return $this->renderAjax('_ajax-grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider
            ]);
        }
        $this->updateMenuItems($searchModel);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionProjectStatus()
    {
        $searchModel = new ProjectStatusSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            'in',
            'c.type_id',
            Yii::$app->user->identity->department->getSubDepartmentsIds()
        ]);
        $this->updateMenuItems($searchModel);
        return $this->render('project-status', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionUserStatus()
    {
        $searchModel = new UserStatusModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            'in',
            'u.type_id',
            Yii::$app->user->identity->department->getSubDepartmentsIds()
        ]);
        $this->updateMenuItems($searchModel);
        return $this->render('user-status', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionTodoAll()
    {
        $searchModel = new UserSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        $dataProvider->query->joinWith('department as d');

        // techincal Team Work
        if (! User::isAdmin() && ! User::hasAccess(5000, 'HR')) {
            if (Yii::$app->user->identity->department->type_id == 0) {

                $dataProvider->query->andWhere([
                    'd.type_id' => 0
                ]);
            } else {
                $dataProvider->query->andWhere([
                    'd.type_id' => Yii::$app->user->identity->type_id
                ]);
            }
        }

        $dataProvider->query->joinWith('role as r');
        $dataProvider->query->andWhere([
            'not in',
            'r.rank_id',
            [
                1,
                100000
            ]
        ]);

        $usersQuery = clone $dataProvider->query;
        $userListdata = $usersQuery->select('u.id')->column();

        $workTimeQuery = Task::getMy($userListdata);

        $requestQuery = Request::getMy($userListdata);

        $total_time = $workTimeQuery->sum('estimated_time') - $workTimeQuery->sum('actual_time');
        $total_time += $requestQuery->sum('estimated_time') - $requestQuery->sum('actual_time');
        $this->updateMenuItems();
        return $this->render('todo', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'total_time' => $total_time
        ]);
    }

    public function actionTodo($user = null)
    {
        $searchModel = new UserSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        if (! empty($user)) {
            $dataProvider->query->andWhere([
                'u.id' => $user
            ]);
            $searchModel->id = $user;
        } else {

            $dataProvider->query->andWhere([
                'in',
                'u.type_id',
                Yii::$app->user->identity->type->getSubDepartmentsIds()
            ]);
            $dataProvider->query->joinWith('role as r');
            $dataProvider->query->andWhere([
                'not in',
                'r.rank_id',
                [
                    1,
                    100000
                ]
            ]);
        }

        $dataProvider->pagination = false;
        $usersQuery = Yii::$app->user->identity->type->getUserIds();
        $workTimeQuery = Task::getMy($usersQuery);
        $workTimeQuery->orderBy([
            'planned_end_date' => SORT_ASC,
            'priority_id' => SORT_DESC
        ]);

        $requestQuery = Request::getMy($usersQuery);
        $requestQuery->orderBy([
            'created_on' => SORT_ASC
        ]);

        $total_time = $workTimeQuery->sum('estimated_time') - $workTimeQuery->sum('actual_time');
        $total_time += $requestQuery->sum('estimated_time') - $requestQuery->sum('actual_time');

        $this->updateMenuItems($searchModel);

        return $this->render('todo', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'total_time' => $total_time
        ]);
    }

    public function actionMyTodo()
    {
        $user_id = Yii::$app->user->id;
        $searchModel = new UserSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            'u.id' => $user_id
        ]);

        $workTimeQuery = Task::getMy($user_id);
        $workTimeQuery->orderBy([
            'planned_end_date' => SORT_ASC,
            'priority_id' => SORT_DESC
        ]);
        $requestQuery = Request::getMy($user_id);
        $requestQuery->orderBy([
            'created_on' => SORT_ASC
        ]);
        $total_time = $workTimeQuery->sum('estimated_time') - $workTimeQuery->sum('actual_time');
        $total_time += $requestQuery->sum('estimated_time') - $requestQuery->sum('actual_time');

        $this->updateMenuItems($searchModel);

        return $this->render('todo', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'total_time' => $total_time
        ]);
    }

    /**
     * Displays a single Team model.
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
     * Creates a new Team model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Team();
        $model->loadDefaultValues();

        $searchModel = new \app\models\search\User();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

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

            $model->project_id = $project->id;
        }
        $subQuery = Team::find()->select('user_id')->where([
            'project_id' => $id
        ]);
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
        $post = Yii::$app->request->post();

        if (isset($post['Team']) && isset($post['Team']['ids'])) {

            $teamIds = ($post['Team']['ids']);
            if (! empty($teamIds)) {
                foreach ($teamIds as $teamId) {

                    $new = new Team();
                    $new->loadDefaultValues();
                    $new->project_id = $id;
                    $new->role_id = Yii::$app->user->id;
                    $new->user_id = $teamId;

                    if (! $new->save()) {}
                }
                return $this->redirect([
                    'project/view',
                    'id' => $id
                ]);
            }
        }
        $this->updateMenuItems();
        return $this->render('assign', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Updates an existing Team model.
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
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Team();
        $model->loadDefaultValues();

        $model->project_id = $old->project_id;

        $model->role_id = $old->role_id;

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
     * Deletes an existing Team model.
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

    public function actionSend()
    {
        $searchModel = new UserSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        if (! User::isAdmin() || ! User::hasRole("GeneralManager")) {

            $dataProvider->query->andWhere([
                'in',
                'u.type_id',
                Yii::$app->user->identity->type->getSubDepartmentsIds()
            ]);
            $dataProvider->query->joinWith('role as r');
            $dataProvider->query->andWhere([
                'not in',
                'r.rank_id',
                [
                    1,
                    100000
                ]
            ]);
        }
        Team::todo($dataProvider->query);
        Yii::$app->session->setFlash('success', '<strong> Thank you ! </strong> Your todo message has been sent successfully.');
        return $this->redirect('todo');
    }

    /**
     * Truncate an existing Team model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Team::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Team::truncate();
        }
        Yii::$app->session->setFlash('success', 'Team Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionOptimize($user)
    {
        Task::optimiseMyTasksAll($user);
        return $this->redirect([
            'team/todo',
            'user' => $user
        ]);
    }

    public function actionOptimizeAll($user = null)
    {
        if ($user) {
            return $this->actionOptimize($user);
        }
        $searchModel = new UserSearchModel();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);
        $dataProvider->query->joinWith('department as d');

        // techincal Team Work
        if (! User::isAdmin()) {
            if (Yii::$app->user->identity->department->type_id == 0) {

                $dataProvider->query->andWhere([
                    'd.type_id' => 0
                ]);
            } else {
                $dataProvider->query->andWhere([
                    'd.type_id' => Yii::$app->user->identity->type_id
                ]);
            }
        }

        $dataProvider->query->joinWith('role as r');
        $dataProvider->query->andWhere([
            'not in',
            'r.rank_id',
            [
                1,
                100000
            ]
        ]);
        foreach ($dataProvider->query->each() as $user) {

            Task::optimiseMyTasksAll($user);
        }
        return $this->redirect([
            'team/todo-all'
        ]);
    }

    /**
     * Finds the Team model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Team the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Team::findOne($id)) !== null) {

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
                    if (isset($model->project_id)) {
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
            case 'project':
                {
                    if (isset($model->project_id)) {
                        $this->menu['git-sync'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Sync Git Users',
                            'title' => Yii::t('app', 'Sync Git Users'),
                            'url' => [
                                'project/git-sync',
                                'id' => $model->project_id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['assign'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Manage Users',
                            'title' => Yii::t('app', 'Manage Users'),
                            'url' => [
                                'project/assign',
                                'id' => $model->project_id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['delete-user'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span> Delete Users',
                            'title' => Yii::t('app', 'Delete Users'),
                            'url' => [
                                'project/delete-user',
                                'id' => $model->project_id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['message'] = [
                            'label' => '<span class="glyphicon glyphicon-send"></span> Send Message',
                            'title' => Yii::t('app', 'Send Message'),
                            'url' => [
                                'project/message',
                                'id' => $model->project_id
                            ],
                            'class' => 'btn btn-success'
                            // 'visible' => User::isAdmin ()
                        ];
                    }
                }
                break;
            case 'update':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add',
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
                    $this->menu['optimize'] = [
                        'label' => '<span class="glyphicon glyphicon-cog"></span>',
                        'title' => Yii::t('app', 'Optimize All'),
                        'url' => TArrayHelper::merge([
                            'optimize-all'
                        ], Yii::$app->requestedParams)
                    ];
                    if ($model != null) {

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

    public function actionMass($action = 'delete')
    {
        Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Team::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }
}
