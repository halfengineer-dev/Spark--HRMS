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
namespace app\modules\overtime\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\attendance\models\search\Record as AttendanceRecordSearch;
use app\modules\overtime\models\Employee;
use app\modules\overtime\models\Record;
use app\modules\overtime\models\search\Employee as EmployeeSearch;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * EmployeeController implements the CRUD actions for Employee model.
 */
class EmployeeController extends TController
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
                            'mass',
                            'clone'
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
                            'update',
                            'update-payable'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasRankGreaterThan(5000);
                        }
                    ],
                    [
                        'actions' => [
                            'view',
                            'ajax',
                            'accept',
                            'reject',
                            'get-last-overtime-days',
                            'get-team-users',
                            'get-previous-days',
                            'approval'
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
     * Lists all Employee models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new EmployeeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Employee model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id, false);
        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new Employee model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Employee();
        $model->loadDefaultValues();
        $model->state_id = Employee::STATE_INVITED;

        if (is_numeric($id)) {
            $post = Record::findOne($id);
            if ($post == null) {
                throw new NotFoundHttpException('The requested post does not exist.');
            }
            if (! $post->isActive()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            $model->record_id = $id;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'record_id' => Record::class,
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
     * Updates an existing Employee model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        if (! $model->record->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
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
     * Clone an existing Employee model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);
        if (! $old->record->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        $model = new Employee();
        $model->loadDefaultValues();
        $model->state_id = Employee::STATE_INVITED;

        // $model->id = $old->id;
        $model->record_id = $old->record_id;
        // $model->user_id = $old->user_id;
        $model->is_payable = $old->is_payable;
        $model->in_time = $old->in_time;
        $model->out_time = $old->out_time;
        // $model->state_id = $old->state_id;
        $model->type_id = $old->type_id;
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
     * Deletes an existing Employee model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if (! $model->record->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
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
     * Truncate an existing Employee model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Employee::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Employee::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Employee Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionApproval($record_id, $user_id, $approval)
    {
        if (is_numeric($record_id)) {
            $record = Record::findOne($record_id);
            if ($record == null || $record->state_id == Record::STATE_COMPLETED || strtotime(date('Y-m-d H:i:s')) > strtotime($record->date)) {
                throw new NotFoundHttpException('You are not allowed to update record');
            }
        }
        $employee = Employee::find()->where([
            'record_id' => $record_id,
            'user_id' => $user_id
        ])->one();

        if ($employee) {
            $employee->state_id = $approval;
            if ($employee->save()) {
                return $this->redirect($employee->getUrl());
            }
        }
    }

    public function actionAccept($id)
    {
        $model = $this->findModel($id);
        if (! $model->record->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }

        if (! $model->user->isSelf()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        return $this->redirect($model->getUrl());
    }

    public function actionReject($id)
    {
        $model = $this->findModel($id);
        if (! $model->record->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if (! $model->user->isSelf()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        return $this->redirect($model->getUrl());
    }

    /**
     * Returns attendance record of last working saturdays
     *
     * @param integer $id
     * @return string
     */
    public function actionGetLastOvertimeDays($id)
    {
        $model = $this->findModel($id);
        $query = $model->getWorkingSaturdaysRecords();
        $searchModel = new AttendanceRecordSearch();
        $dataProvider = new ActiveDataProvider([
            'query' => $query
        ]);

        return $this->render('@app/modules/attendance/views/record/_ajax-grid', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'employee' => $model
        ]);
    }

    /**
     * Renders list of same department users added in same overtime record
     *
     * @param integer $id
     * @return string
     */
    public function actionGetTeamUsers($id)
    {
        $model = $this->findModel($id);
        $query = $model->getTeamUsers();
        $searchModel = new Employee();

        $dataProvider = new ActiveDataProvider([
            'query' => $query
        ]);
        return $this->render('_ajax-grid', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Renders list of previous Overtime records
     *
     * @param integer $id
     * @return string
     */
    public function actionGetPreviousDays($id)
    {
        $model = $this->findModel($id);
        $query = $model->getPreviousRecords();
        $searchModel = new \app\modules\overtime\models\search\Record();
        $dataProvider = new ActiveDataProvider([
            'query' => $query
        ]);
        return $this->render('last_overtime_days', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'employee' => $model
        ]);
    }

    /**
     * Changes the is_payable option
     *
     * @param integer $id
     * @return \yii\web\Response
     */
    public function actionUpdatePayable($id)
    {
        $model = $this->findModel($id);
        if (! $model->record->isActive()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }
        if ($model->is_payable == true) {
            $model->is_payable = false;
            $msg = 'Not Payable';
        } else {
            $model->is_payable = true;
            $msg = 'Payable';
        }
        if ($model->save()) {
            \Yii::$app->session->setFlash('success', 'Successfully marked ' . $msg);
            return $this->redirect($model->getUrl());
        }
        \Yii::$app->session->setFlash('danger', $model->getErrorsString());
        return $this->redirect($model->getUrl());
    }

    /**
     * Finds the Employee model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Employee the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Employee::findOne($id)) !== null) {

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
                        $this->menu['accept'] = [
                            'label' => '<span class="glyphicon glyphicon-ok"></span>',
                            'title' => Yii::t('app', 'Accept'),
                            'url' => $model->getUrl('accept'),
                            'visible' => $model->user->isSelf()
                        ];
                        $this->menu['reject'] = [
                            'label' => '<span class="glyphicon glyphicon-remove"></span>',
                            'title' => Yii::t('app', 'Reject'),
                            'url' => $model->getUrl('reject'),
                            'visible' => $model->user->isSelf()
                        ];
                        $this->menu['update-payable'] = [
                            'label' => 'payable',
                            'title' => Yii::t('app', 'payable'),
                            'url' => $model->getUrl('update-payable'),
                            'visible' => User::hasRankGreaterThan(10000)
                        ];
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update'),
                            'visible' => User::hasRankGreaterThan(5000)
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
