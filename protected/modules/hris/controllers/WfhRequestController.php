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
namespace app\modules\hris\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\Department;
use app\models\User;
use app\modules\asset\models\Log;
use app\modules\asset\models\Type;
use app\modules\hris\models\WfhRequest;
use app\modules\hris\models\search\WfhRequest as WfhRequestSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * WfhRequestController implements the CRUD actions for WfhRequest model.
 */
class WfhRequestController extends TController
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
                            'index',
                            'add',
                            'view',
                            'update',
                            'clone',
                            'ajax',
                            'export-pdf',
                            'user',
                            'conclusion',
                            'my'
                        ],
                        'allow' => true,
                        'groups' => [
                            'IT',
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'my',
                            'add',
                            'view',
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
     * Lists all WfhRequest models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new WfhRequestSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single WfhRequest model.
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
     * Creates a new WfhRequest model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id = null)
    {
        $model = new WfhRequest();
        $model->loadDefaultValues();
        $model->state_id = WfhRequest::STATE_NEW;
        $model->checkRelatedData([
            'created_by_id' => User::class,
            'type_id' => Type::class
        ]);
        if ($id) {
            $model->user_id = $id;
            $assets = Log::find()->where([
                'user_id' => $id
            ])->andWhere([
                'state_id' => Log::STATE_ACTIVE
            ]);
            if ($assets->count() > 0) {
                foreach ($assets->each() as $asset) {
                    $model->description = $model->description . '<br>' . $asset->device->title;
                }
            }
        }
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

    public function actionUser($id)
    {
        \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $response = [
            'status' => 'NOK'
        ];
        $assets = Log::find()->where([
            'user_id' => $id
        ])->andWhere([
            'state_id' => Log::STATE_ACTIVE
        ]);

        if ($assets->count() > 0) {
            $response['abc'] = null;
            foreach ($assets->each() as $asset) {
                $response['description'][$asset->id] = $asset->device->title;
                $response['abc'] = $response['abc'] . '<br>' . $response['description'][$asset->id];
            }
        }
        $response['status'] = "OK";
        return $response;
    }

    public function actionExportPdf($id)
    {
        $model = $this->findModel($id);

        $it = Department::find()->where([
            'title' => 'IT'
        ])->one();

        $hr = Department::find()->where([
            'title' => 'HR'
        ])->one();

        $html = $this->renderPartial('export', [
            'model' => $model,
            'dept_it' => $it,
            'dept_hr' => $hr
        ]);
        $title = "Wfh Requests";
        $mpdf = new TPdfWriter([
            'mode' => 'utf-8',
            'format' => 'A4-P',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_header' => 0,
            'margin_footer' => 0
        ]);
        $mpdf->WriteHTML($html);
        $mpdf->enableWaterMark('ToXSL');
        $mpdf->Output($title . '.pdf', 'I');
        exit();
    }

    /**
     * Updates an existing WfhRequest model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        if(! User::hasRankGreaterThan(5000)){
            if($model->state_id != WfhRequest::STATE_NEW){
                \Yii::$app->session->setFlash('danger', 'You are not allowed to update in this state!!!');
                return $this->redirect([
                    'index'
                ]);
            }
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

    public function actionConclusion($id)
    {
        $model = $this->findModel($id);
        $model->loadDefaultValues();
        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if ($model->save()) {
                return $this->redirect($model->getUrl());
            }
        }
        return $this->render('conclusion', [
            'model' => $model
        ]);
    }

    /**
     * Clone an existing WfhRequest model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new WfhRequest();
        $model->loadDefaultValues();
        $model->state_id = WfhRequest::STATE_NEW;
        $model->description = $old->description;
        $model->conclusion = $old->conclusion;
        $model->alternate_contact = $old->alternate_contact;
        $model->address = $old->address;
        $model->type_id = $old->type_id;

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
     * Deletes an existing WfhRequest model.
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
     * Truncate an existing WfhRequest model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = WfhRequest::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            WfhRequest::truncate();
        }
        \Yii::$app->session->setFlash('success', 'WfhRequest Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionMy()
    {
        $searchModel = new WfhRequestSearch();
        $this->updateMenuItems();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'in',
            'w.user_id',
            \Yii::$app->user->identity->id
        ]);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Finds the WfhRequest model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return WfhRequest the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = WfhRequest::findOne($id)) !== null) {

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
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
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
            case 'my':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add',
                            'id' => \Yii::$app->user->identity->id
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
                            'url' => $model->getUrl('clone'),
                            'visible' => User::hasRankGreaterThan(5000)
                        ];
                        $this->menu['export-pdf'] = [
                            'label' => '<span class="glyphicon glyphicon-file"></span> PDF',
                            'title' => Yii::t('app', 'Assets Allocation'),
                            'url' => [
                                'export-pdf',
                                'id' => $model->id
                            ],
                            'visible' => User::hasRankGreaterThan(5000)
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
                            'url' => $model->getUrl('delete'),
                            'visible' => User::hasRankGreaterThan(5000)
                        ];
                    }
                }
        }
    }
}
