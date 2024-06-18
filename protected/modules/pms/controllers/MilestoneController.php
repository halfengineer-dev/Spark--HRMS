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
use app\modules\finance\models\Currency;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;
use app\modules\pms\models\search\Milestone as MilestoneSearch;
use app\modules\pms\models\search\Task;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\helpers\Url;

/**
 * MilestoneController implements the CRUD actions for Milestone model.
 */
class MilestoneController extends TController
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
                            'clone',
                            'toggle',
                            'funded'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=9000'
                        ]
                    ],

                    [
                        'actions' => [
                            'view',
                            'index',
                            'tasks',
                            'update'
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

    public function actions()
    {
        return [

            'toggle' => [
                'class' => 'app\components\grid\ToggleAction',
                'modelClass' => Milestone::class
            ]
        ];
    }

    /**
     * Lists all Milestone models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new MilestoneSearch();
        $params = Yii::$app->request->queryParams;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if (is_null($project)) {
                throw new NotFoundHttpException('The requested project does not exist.');
            }
            // if (! $project->isActive()) {
            // throw new NotFoundHttpException('The requested Project is not in a valid state.');
            // }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }

            $searchModel->project_id = $project->id;
            $params['Milestone']['project_id'] = $project->id;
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

    /**
     * Displays a single Milestone model.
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
     * Displays a single Milestone model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionFunded($id)
    {
        $model = $this->findModel($id);

        $model->is_funded = ($model->is_funded) ? 0 : 1;

        $model->updateAttributes([
            'is_funded'
        ]);
        \Yii::$app->session->setFlash('info', 'Milestone updated Successfully');
        $this->redirect($model->getUrl());
    }

    /**
     * Creates a new Milestone model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Milestone();
        $model->loadDefaultValues();
        $model->state_id = Milestone::STATE_NSY;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if ($project == null) {
                throw new NotFoundHttpException('The requested Project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            if (! $project->isActive()) {
                throw new HttpException(403, Yii::t('app', 'The requested Project is not active.'));
            }

            $model->project_id = $id;
            $model->is_extended = $project->client->getProjects()->count() > 1 ? 1 : 0;
            if (! $model->is_extended) {
                $model->is_extended = $model->project->getMilestonesCompleted()->count() > 1 ? 1 : 0;
            }
            $last_code = $model->project->getMilestones()
                ->select('code')
                ->orderBy('code DESC')
                ->scalar();
            $model->code = $last_code + 1;
        }

        $model->planned_start_date = date('Y-m-d');
        $model->planned_end_date = date('Y-m-d', strtotime("+1 day"));

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'currency_id' => Currency::class,
            'project_id' => Project::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {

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
     * Updates an existing Milestone model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if (! User::hasRankGreaterThan(10000) && $model->state_id >= Milestone::STATE_COMPLETED && $model->project->state_id != Project::STATE_PLAN) {
            throw new HttpException(403, Yii::t('app', 'You cannot update it in current state.'));
        }
        if (! User::hasRankGreaterThan(9000) && $model->project->state_id != Project::STATE_PLAN) {
            throw new HttpException(403, Yii::t('app', 'You cannot update it in current project state.'));
        }
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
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
     * Clone an existing Milestone model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Milestone();
        $model->loadDefaultValues();
        $model->state_id = Milestone::STATE_NSY;

        $model->title = $old->title;

        $model->type_id = $old->type_id;

        $model->project_id = $old->project_id;

        $model->description = $old->description;

        $model->planned_start_date = $old->planned_start_date;

        $model->planned_end_date = $old->planned_end_date;

        $model->actual_start_date = $old->actual_start_date;

        $model->actual_end_date = $old->actual_end_date;

        $model->currency_type_id = $old->currency_type_id;

        $model->amount = $old->amount;
        $last_code = $model->project->getMilestones()
            ->select('code')
            ->orderBy('code DESC')
            ->scalar();
        $model->code = $last_code + 1;

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            if ($model->estimated_time > 500) {
                $model->addError('estimated_time', 'Estimated Time can not be greater than 500');
            }
            if (! $model->hasErrors() && $model->save()) {
                return $this->redirect($model->getUrl());
            }
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Milestone model.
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
     * Truncate an existing Milestone model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Milestone::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Milestone::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Milestone Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Renders the ajax-grid for Milestone tasks
     *
     * @param integer $id
     * @return string
     */
    public function actionTasks($id)
    {
        $model = $this->findModel($id);

        $searchModel = new Task();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'milestone_id' => $id
        ]);
        $this->updateMenuItems($model);

        return $this->render('@app/modules/pms/views/task/_ajax-grid', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'menu' => $this->menu['add']
        ]);
    }

    /**
     * Finds the Milestone model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Milestone the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Milestone::findOne($id)) !== null) {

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
                        $this->menu['index'] = [
                            'label' => '<span class="fa fa-solid fa-trash-can-arrow-up"></span>',
                            'title' => Yii::t('app', 'Hide Cost'),
                            'url' => [
                                'index',
                                'id' => $model->project_id,
                                'hide-cost' => 1
                            ]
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
            case 'clone':
                {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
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
            case 'tasks':
                {
                    if (isset($model->project_id)) {
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>',
                            'title' => Yii::t('app', 'Add'),
                            'url' => [
                                '/pms/task/add',
                                'id' => $model->project_id,
                                'm' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                    }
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
                        ],
                        'visible' => User::hasRankGreaterThan(9000)
                    ];
                    if ($model != null) {
                        $this->menu['funded'] = [
                            'label' => ($model->is_funded) ? Yii::t('app', 'Not Funded') : Yii::t('app', 'Funded'),
                            'title' => ($model->is_funded) ? Yii::t('app', 'Not Funded') : Yii::t('app', 'Funded'),
                            'url' => [
                                'funded',
                                'id' => $model->id
                            ],
                            'visible' => User::hasRankGreaterThan(9000) && ($model->project->track_budget)
                        ];
                        if (isset($model->project_id)) {
                            $this->menu['/pms/task/add'] = [
                                'label' => '<span class="glyphicon glyphicon-plus"></span>Add Task',
                                'title' => Yii::t('app', 'Search'),
                                'url' => [
                                    '/pms/task/add',
                                    'id' => $model->project_id,
                                    'm' => $model->id
                                ]
                                // 'visible' => User::isAdmin ()
                            ];
                        }
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>Add Milestone',
                            'title' => Yii::t('app', 'add'),
                            'url' => [
                                'add',
                                'id' => $model->project_id
                            ],
                            'visible' => User::hasRankGreaterThan(9000)
                        ];
                        $this->menu['clone'] = [
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ],
                            'visible' => User::hasRankGreaterThan(9000)
                        ];
                        $this->menu['pms/release-sheet-item/add'] = [
                            'label' => '<span class="glyphicon glyphicon-th"></span>',
                            'title' => Yii::t('app', 'Release Sheet'),
                            'url' => [
                                '/pms/release-sheet-item/add',
                                'id' => $model->project_id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['pms/invoice/add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Add Invoice',
                            'title' => Yii::t('app', 'Invoices'),
                            'url' => [
                                '/pms/invoice/add',
                                'm' => $model->id
                            ],
                            'visible' => User::hasRankGreaterThan(9000) && ($model->project->track_budget)
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasRankGreaterThan(9000)
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete')
                        ];
                    }
                }
        }
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Milestone::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }
}
