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
namespace app\modules\helpdesk\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\helpdesk\models\Permission;
use app\modules\helpdesk\models\Ticket;
use app\modules\helpdesk\models\Type;
use app\modules\helpdesk\models\search\Permission as PermissionSearch;
use app\modules\helpdesk\models\search\TicketType;
use Yii;
use yii\helpers\Url;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * PermissionController implements the CRUD actions for Permission model.
 */
class PermissionController extends TController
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
                            'index',
                            'mass',
                            'fix-permission'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'all-permissions'
                        ],
                        'allow' => true,
                        'groups' => [
                            'IT'
                        ]
                    ],
                    [
                        'actions' => [
                            'my',

                            'add',
                            'view',
                            'update',
                            'clone',
                            'ajax',
                            'reassign',
                            'pending',
                            'convert',
                            'conclusion'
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
     * Lists all Permission models.
     *
     * @return mixed
     */
    public function actionMy()
    {
        $searchModel = new PermissionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            't.created_by_id' => Yii::$app->user->id
        ]);
        /*
         * $dataProvider->query->andWhere([
         * '!=',
         * 'r.state_id',
         * Ticket::STATE_FIXED
         * ]);
         */

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionPending()
    {
        $searchModel = new PermissionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            't.assign_to_id' => Yii::$app->user->id
        ]);
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [
                Permission::STATE_FIXED
            ]
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionIndex()
    {
        $searchModel = new PermissionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Permission model.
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
    
    public function actionAllPermissions()
    {
        $searchModel = new PermissionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        $dataProvider->query->andWhere([
            'helpdesk_id' => 6
        ]);
        
        $dataProvider->query->andWhere([
            'not in',
            't.state_id',
            [
                Permission::STATE_FIXED
            ]
        ]);
        
        $this->updateMenuItems();
        return $this->render('all-permissions', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionConclusion($id)
    {
        $model = $this->findModel($id);
        $model->loadDefaultValues();
        $model->actual_time = '00:00:00';
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->state_id = Ticket::STATE_UNDERREVIEW;
            $model->actual_time = strtotime($model->actual_time) - strtotime("TODAY");
            if ($model->save()) {
                $model->updateHistory('Marked in-Review');
                return $this->goBack($model->getUrl());
            }
        }
        return $this->render('conclusion', [
            'model' => $model
        ]);
    }

    /**
     * Closes All Under Review Permission
     *
     *
     * @return mixed
     */
    public function actionFixPermission()
    {
        $permissions = Permission::find()->where([
            'state_id' => Permission::STATE_UNDERREVIEW
        ]);

        foreach ($permissions->each() as $permission) {
            $permission->state_id = Permission::STATE_FIXED;
            $permission->updateAttributes([
                'state_id'
            ]);
        }

        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Creates a new Permission model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Permission();
        $model->loadDefaultValues();
        $model->state_id = Permission::STATE_NEW;
        $model->expired_date = date('Y-m-d H:i:s', strtotime("+7 day"));
        if (is_numeric($id)) {
            $permission = Type::findOne($id);
        }
        if (! isset($permission)) {
            throw new NotFoundHttpException('The requested type does not exist.');
        }
        $model->helpdesk_id = $id;

        /*
         * if (is_numeric($id)) {
         * $post = Post::findOne($id);
         * if ($post == null)
         * {
         * throw new NotFoundHttpException('The requested post does not exist.');
         * }
         * $model->id = $id;
         *
         * }
         */

        $model->checkRelatedData([
            'assign_to_id' => User::class,
            'created_by_id' => User::class,
            'helpdesk_id' => Type::class,
            'type_id' => TicketType::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->description .= 'IP : ' . Yii::$app->request->userIP . PHP_EOL;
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
     * Updates an existing Permission model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if ($model->state_id >= Permission::STATE_INPROGRESS) {
            throw new HttpException(403, Yii::t('app', 'You cannot update it in current state.'));
        }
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
     * Clone an existing Permission model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Permission();
        $model->loadDefaultValues();

        $model->title = $old->title;

        $model->description = $old->description;

        $model->helpdesk_id = $old->helpdesk_id;

        $model->type_id = $old->type_id;

        $model->state_id = $old->state_id;

        $model->conclusion = $old->conclusion;

        $model->priority_id = $old->priority_id;

        $model->start_date = $old->start_date;

        $model->end_date = $old->end_date;

        $model->expired_date = $old->expired_date;

        $model->assign_to_id = $old->assign_to_id;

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
     * Deletes an existing Permission model.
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
     * Truncate an existing Permission model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Permission::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Permission::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Permission Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $status = Permission::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    public function actionConvert($id)
    {
        $model = $this->findModel($id);
        if ($model != null) {
            $data = $model->attributes;
            $ticket = new Ticket();
            $ticket->loadDefaultValues();
            $ticket->setAttributes($data);
            $ticket->estimated_time = 1800;
            if ($ticket->save()) {
                $model->state_id = Permission::STATE_FIXED;
                $model->save();
                return $this->redirect([
                    'ticket/view',
                    'id' => $ticket->id
                ]);
            }
        }
    }

    public function actionReassign($id, $assign_to_id = null)
    {
        $model = $this->findModel($id);

        if ($assign_to_id) {
            $model->assign_to_id = $assign_to_id;
            if ($model->state_id == Permission::STATE_REJECTED) {
                $model->state_id = Permission::STATE_ASSIGNED;
            }
            if ($model->save()) {
                $model->state_id = Permission::STATE_ASSIGNED;
                $model->updateAttributes([
                    'state_id'
                ]);
                return $this->redirect($model->getUrl());
            }
        }

        $model->assign_to_id = $model->assign_to_id;
        $searchModel = new \app\models\search\User();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            'type_id' => $model->helpdesk->type->id,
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
     * Finds the Permission model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Permission the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Permission::findOne($id)) !== null) {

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
            case 'my':
            case 'pending':
            case 'index':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'ticket/select'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['close-all'] = [
                        'label' => 'Close All',
                        'title' => Yii::t('app', 'Close Under-review'),
                        'url' => [
                            'fix-permission'
                        ],
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to Close All Under-review Permission??"
                        ],
                        'visible' => User::isAdmin()
                    ];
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
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone')
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['convert'] = [
                            'label' => '<span class="glyphicon glyphicon-list"></span> Convert',
                            'title' => Yii::t('app', 'Convert To Ticket'),
                            'url' => $model->getUrl('convert')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span> Add to Task',
                            'title' => Yii::t('app', 'Add to Task'),
                            'url' => Url::toRoute([
                                '/pms/task/add',
                                'id' => null,
                                'ticket_id' => $model->id
                            ])
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['reassign'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span> Re-Assign',
                            'title' => Yii::t('app', 'Reassign'),
                            'url' => $model->getUrl('reassign')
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
