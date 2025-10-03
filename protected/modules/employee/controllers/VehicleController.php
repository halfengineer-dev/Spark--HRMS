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
namespace app\modules\employee\controllers;

use Yii;
use app\modules\employee\models\Vehicle;
use app\modules\employee\models\search\Vehicle as VehicleSearch;
use app\components\TController;
use yii\web\NotFoundHttpException;
use app\models\User;
use yii\web\HttpException;
use app\components\TActiveForm;
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;

/**
 * VehicleController implements the CRUD actions for Vehicle model.
 */
class VehicleController extends TController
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
                            'mass'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'clone',
                            'lock',
                            'un-lock',
                            'index',
                            'expired'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'export-pdf',
                            'ajax',
                            'view',
                            'my',
                            'add',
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

    /**
     * Lists all Vehicle models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new VehicleSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Vehicle model.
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

    public function actionMy()
    {
        $searchModel = new VehicleSearch();
        $params = Yii::$app->request->queryParams;

        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);

        $dataProvider->query->andWhere([
            'user_id' => Yii::$app->user->id
        ]);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionExpired()
    {
        $searchModel = new VehicleSearch();
        $params = Yii::$app->request->queryParams;

        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);

        $dataProvider->query->andWhere([
            'in',
            'u.state_id',
            [
                User::STATE_INACTIVE,
                User::STATE_DELETED
            ]
        ]);

        foreach ($dataProvider->query->each() as $vehicle) {
            $vehicle->softDelete();
        }
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Creates a new Vehicle model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Vehicle();
        $model->loadDefaultValues();
        $model->state_id = Vehicle::STATE_INACTIVE;

        if (is_numeric($id)) {
            $user = User::findOne($id);
            if ($user == null) {
                throw new NotFoundHttpException('The requested post does not exist.');
            }
            $model->user_id = $id;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'user_id' => User::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Vehicle model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if (! (User::isAdmin() || User::hasDepartment("Finance") || User::hasAccess(5000, 'HR')) && $model->is_lock == Vehicle::LOCK) {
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

    public function actionLock($id = null)
    {
        $vehicles = Vehicle::find()->where([
            'is_lock' => Vehicle::UNLOCK
        ]);

        if ($id !== null) {
            $vehicles->andWhere([
                'id' => $id
            ]);
        }

        foreach ($vehicles->each() as $vehicle) {
            $vehicle->is_lock = Vehicle::LOCK;
            $vehicle->updateAttributes([
                'is_lock'
            ]);
        }
        return $this->redirect([
            'index'
        ]);
    }

    public function actionUnLock($id = null)
    {
        $vehicles = Vehicle::find()->where([
            'is_lock' => Vehicle::LOCK
        ]);

        if ($id !== null) {
            $vehicles->andWhere([
                'id' => $id
            ]);
        }
        foreach ($vehicles->each() as $vehicle) {
            $vehicle->is_lock = Vehicle::UNLOCK;
            $vehicle->updateAttributes([
                'is_lock'
            ]);
        }
        return $this->redirect([
            'index'
        ]);
    }

    public function actionExportPdf()
    {
        $model = Vehicle::findActive()->andWhere([
            'in',
            'type_id',
            [
                Vehicle::TYPE_TWO_WHEELER
            ]
        ]);
        $vehicle = Vehicle::findActive()->andWhere([
            'in',
            'type_id',
            [
                Vehicle::TYPE_FOUR_WHEELER
            ]
        ]);
        $html = $this->renderPartial('exportpdf', [
            'models' => $model,
            'vehicles' => $vehicle
        ]);
        $title = "Vehicles List";
        $mpdf = new TPdfWriter([
            'mode' => 'utf-8',
            'format' => 'A4-P',
            'margin_left' => 20,
            'margin_right' => 20,
            'margin_top' => 25,
            'margin_bottom' => 25,
            'margin_header' => 0,
            'margin_footer' => 0
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->Output($title . '.pdf', 'I');
    }

    /**
     * Clone an existing Vehicle model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Vehicle();
        $model->loadDefaultValues();
        $model->state_id = Vehicle::STATE_ACTIVE;
        $model->title = $old->title;
        $model->vehicle_no = $old->vehicle_no;
        $model->user_id = $old->user_id;
        $model->description = $old->description;
        $model->type_id = $old->type_id;
        $model->company_id = $old->company_id;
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
     * Deletes an existing Vehicle model.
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
     * Truncate an existing Vehicle model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Vehicle::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Vehicle::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Vehicle Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Vehicle model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Vehicle the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Vehicle::findOne($id)) !== null) {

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
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment("HR")
                    ];
                }
                break;
            case 'index':
                {
                    $this->menu['expired'] = [
                        'label' => '<span class="glyphicon glyphicon-rocket"></span> Expired',
                        'title' => Yii::t('app', 'Expired'),
                        'url' => [
                            'expired'
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment("HR")
                    ];
                    $this->menu['lock'] = [
                        'label' => '<span class="glyphicon glyphicon-lock"></span> Lock',
                        'title' => Yii::t('app', 'Lock'),
                        'url' => [
                            'lock'
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment("HR")
                    ];
                    $this->menu['un-lock'] = [
                        'label' => '<span class="fa fa-unlock"></span> Unlock',
                        'title' => Yii::t('app', 'Unlock'),
                        'url' => [
                            'un-lock'
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment("HR")
                    ];
                    $this->menu['export-pdf'] = [
                        'label' => '<span class="fa fa-file-pdf-o"></span> Export',
                        'title' => Yii::t('app', 'Pdf'),
                        'url' => [
                            'export-pdf'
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
                            'data-confirm' => "Are you sure to delete these items?"
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            case 'update':
                {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment("HR")
                    ];
                }
                break;
            case 'my':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add',
                            'id' => Yii::$app->user->id
                        ]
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
                        ],
                        'visible' => (User::hasDepartment("HR") && User::isAdmin())
                    ];
                    if ($model != null) {
                        $this->menu['lock'] = [
                            'label' => '<span class="glyphicon glyphicon-lock"></span> Lock',
                            'title' => Yii::t('app', 'Lock'),
                            'url' => [
                                'lock',
                                'id' => $model->id
                            ],
                            'visible' => User::isAdmin() || User::hasDepartment("HR")
                        ];

                        $this->menu['un-lock'] = [
                            'label' => '<span class="fa fa-unlock"></span> Unlock',
                            'title' => Yii::t('app', 'Unlock'),
                            'url' => [
                                'un-lock',
                                'id' => $model->id
                            ],
                            'visible' => User::isAdmin() || User::hasDepartment("HR")
                        ];
                        $this->menu['clone'] = array(
                            'label' => '<i class="fa fa-clone"></i> Clone',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone'),
                            'visible' => (User::hasDepartment("HR"))
                        );
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::isAdmin() || User::hasDepartment("HR")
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
}
