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

use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\employee\models\Gratuity;
use app\modules\employee\models\Profile;
use app\modules\employee\models\search\Gratuity as GratuitySearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\helpers\VarDumper;

/**
 * GratuityController implements the CRUD actions for Gratuity model.
 */
class GratuityController extends TController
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
                            'index',
                            'add',
                            'view',
                            'update',
                            'clone',
                            'ajax',
                            'mass',
                            'process'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasAccess(5000, 'HR') || User::hasAccess(5000, 'Finance');
                        }
                    ],
                    [
                        'actions' => [
                            'view',
                            'ajax'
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
     * Lists all Gratuity models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new GratuitySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionProcess($id)
    {
        $model = $this->findModel($id);
        if ($model->state_id != Gratuity::STATE_APPROVED) {
            \Yii::$app->session->setFlash('danger', 'Gratuity Not Approved !!!');
            return $this->redirect(Yii::$app->request->referrer);
        }
        if ($model->settlement()) {
            \Yii::$app->session->setFlash('danger', 'Gratuity Processed Successfully !!!');
        } else {
            \Yii::$app->session->setFlash('warning', 'Gratuity Not Processed !!!');
        }
        return $this->redirect(Yii::$app->request->referrer);
    }

    /**
     * Displays a single Gratuity model.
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
     * Creates a new Gratuity model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Gratuity();
        $model->loadDefaultValues();
        $model->state_id = Gratuity::STATE_INACTIVE;

        if (is_numeric($id)) {
            $profile = Profile::findOne($id);
            if ($profile == null) {
                throw new NotFoundHttpException('The requested post does not exist.');
            }
            $model->employee_id = $id;
        }
        $model->checkRelatedData([
            'created_by_id' => User::class,
            'employee_id' => Profile::class
        ]);

        $model->to_date = date('Y-m-d');
        $latsGratuity = $model->lastGratuity();
        $model->from_date = ! empty($latsGratuity) ? $latsGratuity->paid_on : date('Y-m-d', strtotime($profile->joining_date));
        if (! empty($profile->exit_date)) {
            $model->to_date = date('Y-m-d', strtotime($profile->exit_date));
        }
        $gratuity = Gratuity::find()->Where([
            'OR',
            [
                'between',
                'DATE(to_date)',
                $model->from_date,
                $model->to_date
            ],
            [
                'between',
                'DATE(from_date)',
                $model->from_date,
                $model->to_date
            ]
        ])
            ->andWhere([
            'employee_id' => $model->employee_id
        ])
            ->one();
        if ($gratuity) {
            \Yii::$app->session->setFlash('danger', 'Gratuity already added for this time period !!!');
            return $this->redirect(Yii::$app->request->referrer);
        }
        $model->duration = $model->getDuration();
        $model->amount = $model->getAmount();
        $post = \yii::$app->request->post();
        if ($model->load($post)) {
            $model->duration = $model->getDuration();
            $model->amount = $model->getAmount();

            if (\yii::$app->request->isAjax) {
                \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                return TActiveForm::validate($model);
            }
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
     * Updates an existing Gratuity model.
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

        $model->duration = $model->getDuration();
        $model->amount = $model->getAmount();

        if ($model->load($post)) {

            $model->duration = $model->getDuration();
            $model->amount = $model->getAmount();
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
     * Clone an existing Gratuity model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Gratuity();
        $model->loadDefaultValues();
        $model->state_id = Gratuity::STATE_ACTIVE;

        // $model->id = $old->id;
        $model->amount = $old->amount;
        $model->employee_id = $old->employee_id;
        $model->duration = $old->duration;
        // $model->state_id = $old->state_id;
        $model->type_id = $old->type_id;
        $model->from_date = $old->from_date;
        $model->to_date = $old->to_date;
        $model->paid_on = $old->paid_on;
        $model->transaction_no = $old->transaction_no;
        // $model->created_on = $old->created_on;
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
     * Deletes an existing Gratuity model.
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
     * Truncate an existing Gratuity model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Gratuity::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Gratuity::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Gratuity Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Gratuity model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Gratuity the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Gratuity::findOne($id)) !== null) {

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
                        ],
                        'visible' => User::hasAccess(5000, 'HR')
                    ];
                    if ($model != null) {
                        $this->menu['gratuity'] = [
                            'label' => '<span class="glyphicon glyphicon-refresh">payment</span>',
                            'title' => Yii::t('app', 'payment'),
                            'url' => $model->getUrl('process'),
                            'visible' => User::hasAccess(1000, 'Finance') && $model->state_id == Gratuity::STATE_APPROVED
                        ];
                        $this->menu['clone'] = [
                            'label' => '<span class="glyphicon glyphicon-copy">Clone</span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone'),
                            'visible' => User::hasAccess(1000, 'HR') || User::hasAccess(1000, 'Finance')
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasAccess(5000, 'HR') || User::hasAccess(1000, 'Finance')
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::hasAccess(5000, 'HR') || User::hasAccess(1000, 'Finance')
                        ];
                    }
                }
        }
    }
}
