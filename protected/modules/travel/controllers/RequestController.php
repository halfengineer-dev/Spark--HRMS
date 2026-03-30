<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
namespace app\modules\travel\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\components\helpers\TFileHelper;
use app\models\User;
use app\modules\employee\models\Profile;
use app\modules\travel\models\Request;
use app\modules\travel\models\Type;
use app\modules\travel\models\search\Request as RequestSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * RequestController implements the CRUD actions for Request model.
 */
class RequestController extends TController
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
                            'delete'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Directors',
                            'HR',
                            'Finance'
                        ]
                    ],
                    [
                        'actions' => [
                            'add',
                            'view',
                            'update',
                            'clone',
                            'ajax',
                            'conclusion',
                            'pending',
                            'ongoing',
                            'export-expenses',
                            'index'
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
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if (! User::isAdmin() || ! User::hasDepartment("Finance")) {
            $dataProvider->query->andWhere([
                'employee_id' => Yii::$app->user->id
            ]);
        }
        $this->updateMenuItems();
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
            'state_id' => Request::STATE_PENDING
        ]);
        if (! User::isAdmin() || ! User::hasDepartment("Finance")) {
            $dataProvider->query->andWhere([
                'employee_id' => Yii::$app->user->id
            ]);
        }
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionOngoing()
    {
        $searchModel = new RequestSearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params);
        $today = date('Y-m-d');
        $dataProvider->query->andWhere([
            '<=',
            'travel_date',
            $today
        ])
            ->andWhere([
            'or',
            [
                '>=',
                'return_date',
                $today
            ],
            [
                'return_date' => null
            ]
        ])
            ->andWhere([
            'state_id' => Request::STATE_APPROVED
        ]);
        if (! User::isAdmin() || ! User::hasDepartment("Finance")) {
            $dataProvider->query->andWhere([
                'employee_id' => Yii::$app->user->id
            ]);
        }
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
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
    public function actionAdd($id = null)
    {
        $model = new Request();
        $model->loadDefaultValues();
        $model->state_id = Request::STATE_PENDING;

        if (! is_numeric($id)) {
            $profile = Profile::findOne(Yii::$app->user->id);
            if ($profile === null) {
                $profile = Profile::findOne([
                    'created_by_id' => Yii::$app->user->id
                ]);
            }
        } else {
            $profile = Profile::findOne($id);
        }

        if ($profile === null) {
            throw new NotFoundHttpException('The requested employee profile does not exist.');
        }

        // Assign the actual ID (Primary Key) to your model
        $model->employee_id = $profile->id;

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'employee_id' => Profile::class,
            'type_id' => Type::class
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
     * Updates an existing Request model.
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
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Clone an existing Request model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Request();
        $model->loadDefaultValues();
        $model->state_id = Request::STATE_PENDING;

        // $model->id = $old->id;
        $model->name = $old->name;
        $model->destination = $old->destination;
        $model->travel_date = $old->travel_date;
        $model->return_date = $old->return_date;
        $model->mode = $old->mode;
        $model->employee_id = $old->employee_id;
        $model->purpose = $old->purpose;
        $model->conclusion = $old->conclusion;
        // $model->state_id = $old->state_id;
        $model->type_id = $old->type_id;
        // $model->created_on = $old->created_on;
        $model->updated_on = $old->updated_on;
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

    public function actionConclusion($id)
    {
        $model = $this->findModel($id);
        $model->scenario = "conclusion";
        $model->loadDefaultValues();
        $post = Yii::$app->request->post();
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->state_id = Request::STATE_INREVIEW;
            if (! $model->hasErrors() && $model->save()) {
                $model->updateHistory('Marked in-Review');
                return $this->redirect($model->getUrl());
            }
        }

        return $this->render('conclusion', [
            'model' => $model
        ]);
    }

    public function actionExportExpenses($id, $show_html = false)
    {
        // Eager load all relations for performance
        $model = Request::find()->where([
            'id' => $id
        ])
            ->with([
            'employee',
            'bookings',
            'accomodations',
            'events',
            'expenses'
        ])
            ->one();

        if (! $model) {
            throw new \yii\web\NotFoundHttpException('Travel Request not found');
        }

        $html = $this->renderPartial('expense_report', [
            'model' => $model,
            'routes' => $model->activeRoutes,
            'bookings' => $model->activeBookings,
            'accommodations' => $model->activeAccomodations,
            'events' => $model->activeEvents,
            'expenses' => $model->activeExpenses
        ]);

        if ($show_html) {
            return $html;
        }

        $mpdf = new TPdfWriter([
            'margin_top' => 20,
            'margin_left' => 15,
            'margin_right' => 15,
            'format' => 'A4'
        ]);

        $mpdf->WriteHTML($html);

        $name = "Expense-Report-RQ-" . $model->id . "-" . date('Ymd');
        $path = TFileHelper::getTempDirectory() . '/' . TFileHelper::cleanFilePath($name) . '.pdf';

        $mpdf->Output($path, 'F');

        @ob_clean();
        return Yii::$app->response->sendFile($path);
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
                        $this->menu['export'] = array(
                            'label' => '<span class="glyphicon glyphicon-file">Export Expenses</span>',
                            'title' => Yii::t('app', 'Export'),
                            'url' => [
                                'export-expenses',
                                'id' => $model->id
                            ]
                        );
                        /*
                         * $this->menu['clone'] = [
                         * 'label' => '<i class="fa fa-clone"></i> Clone',
                         * 'title' => Yii::t('app', 'Clone'),
                         * 'url' => $model->getUrl('clone')
                         * // 'visible' => User::isAdmin ()
                         * ];
                         */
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
