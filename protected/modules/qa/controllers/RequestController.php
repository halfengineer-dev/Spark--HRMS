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
namespace app\modules\qa\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\pms\models\search\Team;
use app\modules\qa\models\Request;
use app\modules\qa\models\TestPlan;
use app\modules\qa\models\Type;
use app\modules\qa\models\search\Request as RequestSearch;
use Yii;
use yii\helpers\Html;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\helpers\VarDumper;

/**
 * RequestController implements the CRUD actions for Request model.
 */
class RequestController extends TController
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
                            'mass'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'update-result',
                            'reassign',
                            'qa-reassign',
                            'index',
                            'inreview',
                            'clone'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=1000'
                        ]
                    ],
                    [
                        'actions' => [
                            'update-result'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=100'
                        ]
                    ],
                    [
                        'actions' => [
                            'update-result',
                            'reassign'
                        ],
                        'allow' => true,
                        'groups' => [
                            'QA'
                        ]
                    ],
                    [
                        'actions' => [
                            'project',
                            'my',
                            'pending',
                            'team-request',
                            'add',
                            'update',
                            'view',
                            'ajax',
                            'issue',
                            'assign-me'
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
     * Lists all Request models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new RequestSearch();
        $params = Yii::$app->request->queryParams;

        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Request models.
     *
     * @return mixed
     */
    public function actionProject($id)
    {
        $searchModel = new RequestSearch();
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
            $params['Request']['project_id'] = $project->id;
        }

        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);

        if (\yii::$app->request->isAjax && $id != null) {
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
        $searchModel = new RequestSearch();
        $params = Yii::$app->request->queryParams;

        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);

        $dataProvider->query->andWhere([
            'assign_to_id' => Yii::$app->user->id
        ]);

        $dataProvider->query->andFilterWhere([
            'in',
            'r.state_id',
            [
                Request::STATE_ASSIGNED,
                Request::STATE_INPROGRESS,
                Request::STATE_HOLD
            ]
        ]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionPending()
    {
        $searchModel = new RequestSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            'r.state_id',
            [
                Request::STATE_ASSIGNED
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionTeamRequest()
    {
        $searchModel = new RequestSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            'r.state_id',
            [
                Request::STATE_INPROGRESS,
                Request::STATE_ASSIGNED
            ]
        ])->andWhere([
            'manager_id' => Yii::$app->user->id
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionUpdateResult($id, $result = null)
    {
        $model = $this->findModel($id);

        $old_result = is_numeric($model->result) ? $model->getResult() : null;

        $model->result = $result;
        // $model->state_id = Request::STATE_COMPLETED;

        if ($model->save()) {
            $msg = 'Result Updated : To ' . $model->result;
            if ($old_result != null) {

                $msg = 'Result Updated : From ' . $old_result . ' to ' . $model->result;
            }
            \Yii::$app->session->setFlash('success', $msg);
        } else {
            VarDumper::dump($model);
            exit();
        }

        return $this->redirect($model->getUrl());
    }

    /**
     * Displays a single Request model.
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
     * Creates a new Request model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Request();
        $model->loadDefaultValues();
        $model->state_id = Request::STATE_REJECTED;
        $model->planned_start_date = date('Y-m-d');
        $model->planned_end_date = date('Y-m-d', strtotime("+1 day"));
        $model->type_id = 1;
        $model->result = '-';

        if (! is_numeric($id)) {
            throw new NotFoundHttpException('The requested Project does not exist.');
        }
        $project = Project::findOne($id);

        if ($project == null) {
            throw new NotFoundHttpException('The requested Project does not exist.');
        }
        if (User::isAdmin()) {
            $model->title = Html::encode($project->title) . '_' . date('Y-m-d');
        }
        if (! $project->isActive()) {
            throw new NotFoundHttpException('The requested Project is not in a valid state.');
        }
        if (! $project->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        $model->project_id = $project->id;

        $requestQuery = $project->getTestRequests()->andWhere([
            'not in',
            'state_id',
            [
                Request::STATE_COMPLETED,
                Request::STATE_CLOSED
            ]
        ]);
        if ($requestQuery->count() > 0) {
            $model->addError('project_id', "Test request on this project already exist.");
        }

        $tasksQuery = $project->getTasks()->andWhere([
            'state_id' => Task::STATE_UNDERREVIEW
        ]);

        foreach ($tasksQuery->each() as $task) {
            $model->description .= $task->linkify() . '<br/>';
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'test_plan_id' => TestPlan::class,
            'type_id' => Type::class
        ]);

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->estimated_time = strtotime($post['Request']['estimated_time']) - strtotime('TODAY');
            if ($model->save()) {

                return $this->redirect($model->getUrl());
            }
        }

        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Request model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->estimated_time = gmdate('H:i', $model->estimated_time);
        if ($model->state_id == Request::STATE_INPROGRESS && (! User::hasRankGreaterThan(1000))) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if (isset($post['Request']['estimated_time'])) {
                $model->estimated_time = Request::getSeconds($post['Request']['estimated_time']);
            }
            if ($model->save()) {
                return $this->redirect($model->getUrl());
            }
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

        $model = new Request();
        $model->loadDefaultValues();
        $model->state_id = Request::STATE_REJECTED;

        $model->title = $old->title;

        $model->description = $old->description;

        $model->build_path = $old->build_path;

        $model->build_access = $old->build_access;

        $model->platform_id = $old->platform_id;

        $model->test_plan_id = $old->test_plan_id;

        $model->project_id = $old->project_id;

        $model->type_id = $old->type_id;

        $model->priority_id = $old->priority_id;

        $model->progress_id = $old->progress_id;

        // $model->check_date = $old->check_date;

        $model->start_date = $old->start_date;

        $model->end_date = $old->end_date;

        $model->result = '-';

        $model->update_time = $old->update_time;

        $model->assign_to_id = $old->assign_to_id;
        $model->estimated_time = gmdate('H:i', $old->estimated_time);

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if (isset($post['Request']['estimated_time'])) {
                $model->estimated_time = Request::getSeconds($post['Request']['estimated_time']);
            }
            if ($model->save()) {
                return $this->redirect($model->getUrl());
            }
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Request model.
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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Request::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    public function actionQaReassign($id, $action = null, $user = null)
    {
        $model = $this->findModel($id);
        $searchModel = new \app\models\search\User();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->where([
            'in',
            'state_id',
            [
                User::STATE_ACTIVE
            ]
        ])->andWhere([
            'type_id' => '9'
        ]);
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

        $this->updateMenuItems();
        return $this->render('qa-reassign', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionReassign($id, $assign_to_id = null)
    {
        $model = $this->findModel($id);

        if ($assign_to_id) {
            $user = User::findOne($assign_to_id);

            if ($user && $user->isActive()) {
                $model->project->addTeam($user);
                $model->assign_to_id = $assign_to_id;
                if ($model->state_id == Request::STATE_REJECTED) {
                    $model->state_id = Request::STATE_ASSIGNED;
                }
                if ($model->save()) {
                    return $this->redirect($model->getUrl());
                }
            }
        }

        $model->old_assign_to_id = $model->assign_to_id;
        $searchModel = new Team();
        $params = Yii::$app->request->queryParams;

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

        $searchModel->project_id = $project->id;
        $params['Team']['project_id'] = $project->id;

        $dataProvider = $searchModel->search($params);

        $this->updateMenuItems();
        return $this->render('reassign', [
            'model' => $model,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Truncate an existing Request model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Request::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Request::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Request Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionInreview()
    {
        $searchModel = new RequestSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'in',
            'r.state_id',
            [
                Request::STATE_INREVIEW
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
    
    public function actionAssignMe($id)
    {
        $model = $this->findModel($id);
        $model->assign_to_id = Yii::$app->user->id;
        if($model->save()) {
            \Yii::$app->session->setFlash('success', 'Request assign successfully!!!');
        } else {
            \Yii::$app->session->setFlash('error', 'Error while assigning request to yourself!!!');
        }
        return $this->redirect($model->getUrl());
    }

    /**
     * Finds the Request model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Request the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Request::findOne($id)) !== null) {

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
            case 'pending':
            case 'my':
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
                        $this->menu['assign-me'] = [
                            'label' => '<span class="glyphicon glyphicon-user"></span> AssignMe',
                            'title' => Yii::t('app', 'Assign to me'),
                            'url' => $model->getUrl('assign-me')
                            // 'visible' => User::isAdmin ()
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
                        $this->menu['reassign'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span> Re-Assign',
                            'title' => Yii::t('app', 'Reassign'),
                            'url' => $model->getUrl('reassign'),
                            'visible' => User::hasRankGreaterThan('1000')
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
