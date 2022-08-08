<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\pms\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use app\models\EmailQueue;
use app\models\User;
use app\modules\attendance\models\Holiday;
use app\modules\pms\models\Platform;
use app\modules\pms\models\Project;
use app\modules\pms\models\ReleaseSheetItem;
use app\modules\pms\models\Team;
use app\modules\pms\models\search\ReleaseSheetItem as ReleaseSheetItemSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * ReleaseSheetItemController implements the CRUD actions for ReleaseSheetItem model.
 */
class ReleaseSheetItemController extends TController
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
                            'delete'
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
                        'ranks' => [
                            '>=5000'
                        ]
                    ],
                    [
                        'actions' => [
                            'my',
                            'project',
                            'index',
                            'view',
                            'ajax',
                            'today',
                            'report'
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
     * Lists all ReleaseSheetItem models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ReleaseSheetItemSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $active_projects = Project::getActiveQuery()->select('id');
        $dataProvider->query->andWhere([
            'in',
            'p.id',
            $active_projects
        ]);
        $dataProvider->pagination = false;
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionProject($id)
    {
        $searchModel = new ReleaseSheetItemSearch();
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
            $params['ReleaseSheetItem']['project_id'] = $project->id;
        }

        $dataProvider = $searchModel->search($params);

        $this->updateMenuItems($searchModel);
        return $this->render('_release', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'menu' => $this->menu['release-sheet-item/add']
        ]);
    }

    public function actionMy($date = null)
    {
        $searchModel = new ReleaseSheetItemSearch();
        $params = Yii::$app->request->queryParams;

        if (is_null($date)) {
            $date = date('Y-m-d');
        }

        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'release_date' => $date
        ])->andWhere([
            'not in',
            'p.state_id',
            [
                Project::STATE_HOLD,
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);

        $dataProvider->query->andWhere([
            'in',
            'project_id',
            Team::myProjects()
        ]);
        $dataProvider->query->orderBy('project_id ASC');
        $dataProvider->pagination = false;

        return $this->render('today', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'menu' => isset($this->menu['add']) ? $this->menu['add'] : null
        ]);
    }

    public function actionToday($manager_id = null, $date = null, $send = false)
    {
        $searchModel = new ReleaseSheetItemSearch();
        $params = Yii::$app->request->queryParams;

        if (is_null($date)) {

            $date = date('Y-m-d');
        }

        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'release_date' => $date
        ])->andWhere([
            'not in',
            'p.state_id',
            [
                Project::STATE_HOLD,
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);
        $dataProvider->query->andWhere([
            'not in',
            'r.state_id',
            [
                ReleaseSheetItem::STATE_DRAFT,
                ReleaseSheetItem::STATE_CANCELLED
            ]
        ]);
        if ($manager_id) {
            $dataProvider->query->andWhere([
                'in',
                'project_id',
                Team::managedProjects($manager_id)
            ]);
        }
        $dataProvider->query->orderBy('project_id ASC');
        $dataProvider->pagination = false;
        $this->updateMenuItems($searchModel);

        if ($send) {

            // $dataProvider->query->groupBy('project_id');
            $release_users = [];
            foreach ($dataProvider->query->each() as $item) {
                $message = TEmailTemplateHelper::renderFile('@app/modules/pms/template/releaseSheet.php', [
                    'item' => $item
                ]);

                $subject = "[Release Plan ] " . $item->project . ':' . $item->platform;

                $usersQuery = $item->project->getTeamListQuery();
                foreach ($usersQuery->each() as $to) {
                    if (! $to->isActive()) {
                        continue;
                    }
                    $release_users[$to->id] = $to;
                    EmailQueue::add([
                        'from' => Yii::$app->user->identity->email,
                        'to' => $to,
                        'subject' => $subject,
                        'html' => $message
                    ], true);
                }
            }

            $searchModel = new \app\models\search\User();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
            $query = $dataProvider->query->active();
            $query->joinWith('department as d')
                ->andWhere([
                'd.type_id' => Department::TYPE_TECHNICAL
            ])
                ->andWhere([
                'not in',
                'u.id',
                array_keys($release_users)
            ]);
            Yii::$app->session->setFlash('success', '<strong> Thank you ! </strong> Release Sheet has been sent to : ' . count($release_users) . ' successfully.');

            return $this->render('//user/index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider
            ]);
        }

        return $this->render('today', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'menu' => isset($this->menu['add']) ? $this->menu['add'] : null
        ]);
    }

    public function actionReport($date = null, $send = false)
    {
        $searchModel = new ReleaseSheetItemSearch();
        $params = Yii::$app->request->queryParams;

        if (is_null($date)) {
            $date = date('Y-m-d');
        }

        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'release_date' => $date
        ])->andWhere([
            'not in',
            'p.state_id',
            [
                Project::STATE_HOLD,
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);
        $dataProvider->query->orderBy('project_id ASC');

        $this->updateMenuItems($searchModel);

        if ($send) {

            $message = TEmailTemplateHelper::renderFile('@app/modules/pms/template/release-sheet-report.php', [
                'query' => $dataProvider->query
            ]);
            $subject = "[Report] Release Plan";
            foreach ([
                'pc@toxsltech.com',
                'shiv@toxsltech.com'
            ] as $emailid) {
                EmailQueue::add([
                    'from' => Yii::$app->user->identity->email,
                    'to' => $emailid,
                    'subject' => $subject,
                    'html' => $message
                ], true);
            }
        }
        Yii::$app->session->setFlash('success', '<strong> Thank you ! </strong> Release Sheet has been sent successfully.');
        return $this->redirect('today');
    }

    /**
     * Displays a single ReleaseSheetItem model.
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
     * Creates a new ReleaseSheetItem model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new ReleaseSheetItem();
        $model->loadDefaultValues();
        $model->state_id = ReleaseSheetItem::STATE_DRAFT;
        $model->release_date = date('Y-m-d');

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

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'project_id' => Project::class,
            'platform_id' => Platform::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $holiday = Holiday::find()->where([
                'day' => $model->release_date
            ])
                ->andWhere([
                'is_working' => Holiday::IS_NOT_WORKING
            ])
                ->one();
            if ($holiday) {
                Yii::$app->session->setFlash('error', "There is Holiday on the date: $model->release_date");
                return $this->render('add', [
                    'model' => $model
                ]);
            }
            if ($model->save()) {
                return $this->redirect($model->project->getUrl());
            }
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing ReleaseSheetItem model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = 'update';
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $holiday = Holiday::find()->where([
                'day' => $model->release_date
            ])
                ->andWhere([
                'is_working' => Holiday::IS_NOT_WORKING
            ])
                ->one();
            if ($holiday) {
                Yii::$app->session->setFlash('error', "There is Holiday on the date: $model->release_date");
                return $this->render('update', [
                    'model' => $model
                ]);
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
     * Clone an existing ReleaseSheetItem model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new ReleaseSheetItem();
        $model->loadDefaultValues();
        $model->state_id = ReleaseSheetItem::STATE_DRAFT;

        // $model->id = $old->id;
        $model->description = $old->description;
        $model->project_id = $old->project_id;
        $model->milestone_id = $old->milestone_id;
        $model->platform_id = $old->platform_id;
        $model->type_id = $old->type_id;
        // $model->state_id = $old->state_id;
        $model->comment = $old->comment;
        $model->release_date = $old->release_date;
        $model->client_date = $old->client_date;
        // $model->created_by_id = $old->created_by_id;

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
     * Deletes an existing ReleaseSheetItem model.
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
     * Truncate an existing ReleaseSheetItem model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = ReleaseSheetItem::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            ReleaseSheetItem::truncate();
        }
        \Yii::$app->session->setFlash('success', 'ReleaseSheetItem Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the ReleaseSheetItem model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return ReleaseSheetItem the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = ReleaseSheetItem::findOne($id)) !== null) {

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
            case 'today':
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
                        $this->menu['release-sheet-item/add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus btn btn-success"></span>',
                            'title' => Yii::t('app', 'Add'),
                            'url' => [
                                'release-sheet-item/add',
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
                            'data-confirm' => "Are you sure to delete these items?"
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            case 'update':
                {
                    // $this->menu['add'] = [
                    // 'label' => '<span class="glyphicon glyphicon-plus"></span>',
                    // 'title' => Yii::t('app', 'add'),
                    // 'url' => [
                    // 'add'
                    // ],
                    // 'visible' => User::isAdmin ()
                    // ];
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
                        $this->menu['clone'] = [
                            'label' => '<span class="glyphicon glyphicon-copy">Clone</span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone')
                            // 'visible' => User::isAdmin ()
                        ];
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
