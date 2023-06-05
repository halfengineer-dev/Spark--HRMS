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
namespace app\modules\attendance\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\Department;
use app\models\User;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\search\LeaveRequest as LeaveRequestSearch;
use app\modules\attendance\models\search\Record as RecordSearch;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\attendance\models\Holiday;
use app\modules\attendance\models\Record;

/**
 * LeaveRequestController implements the CRUD actions for LeaveRequest model.
 */
class LeaveRequestController extends TController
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
                            'index'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Directors',
                            'HR'
                        ]
                    ],

                    [
                        'actions' => [
                            'add',
                            'view',
                            'update',
                            'clone',
                            'my',
                            'ajax',
                            'pending',
                            'monthwise-leave',
                            'cancel',
                            'monthwise-attendance',
                            'sick-leave'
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
     * Lists all LeaveRequest models.
     *
     * @return mixed
     */
    public function actionIndex($my = false)
    {
        $searchModel = new LeaveRequestSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        if ($my) {
            $dataProvider->query->andWhere([
                'l.created_by_id' => Yii::$app->user->id
            ]);
        }

        if (! User::hasDepartment('HR')) {

            $dataProvider->query->andWhere([
                'in',
                'u.type_id',
                Department::find()->select('id')
                    ->where([
                    'type_id' => Yii::$app->user->identity->department->type_id
                ])
            ]);
        }

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all LeaveRequest models.
     *
     * @return mixed
     */
    public function actionPending()
    {
        $searchModel = new LeaveRequestSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'in',
            'l.state_id',
            [
                LeaveRequest::STATE_PENDING,
                LeaveRequest::STATE_REJECTED
            ]
        ]);
        $dataProvider->query->andWhere([
            'l.created_by_id' => Yii::$app->user->id
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionMy()
    {
        $searchModel = new LeaveRequestSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'l.created_by_id' => Yii::$app->user->id
        ]);

        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionMonthwiseLeave($id, $month = 1)
    {
        $searchModel = new LeaveRequestSearch();
        $params = Yii::$app->request->queryParams;
        if (is_numeric($id)) {
            $leave_model = LeaveRequest::findOne($id);
            if (is_null($leave_model)) {
                throw new NotFoundHttpException('The requested leave does not exist.');
            }
            $searchModel->created_by_id = $leave_model->created_by_id;
            $params['LeaveRequest']['created_by_id'] = $leave_model->created_by_id;
        }
        $model_date = explode(",", $leave_model->start_date);
        $model_start_date = ArrayHelper::getValue($model_date, 0);
        $ids = [];
        $date = date('Y-m-d', strtotime('- ' . $month . ' months'));
        $leaves = LeaveRequest::find()->where([
            'created_by_id' => $leave_model->created_by_id
        ])->
        // ->andWhere([
        // 'in',
        // 'state_id',
        // [
        // LeaveRequest::STATE_PENDING,
        // LeaveRequest::STATE_APPROVED
        // ]
        // ])
        all();

        if ($leaves != null) {
            foreach ($leaves as $leave) {
                $dates = explode(",", $leave->start_date);
                foreach ($dates as $leave_date) {
                    if ($leave_date > $date && $leave_date < $model_start_date) {
                        $ids[] = $leave->id;
                    }
                }
            }
        }
        if (! empty($ids)) {
            $ids = array_unique($ids);
        }
        $dataProvider = $searchModel->search($params);

        $dataProvider->query->andWhere([
            'in',
            'l.id',
            $ids
        ]);
        $this->updateMenuItems();
        return $this->renderAjax('_ajax-grid', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'month' => $month
        ]);
    }

    /**
     * Get Sick records according to month
     *
     * @param integer $id
     * @param number $month
     * @return string
     */
    public function actionSickLeave($id, $month = 1)
    {
        $company_id = Yii::$app->user->company;

        $searchModel = new RecordSearch();

        $searchModel->company_id = $company_id;
        $present = date('Y-m');
        $dataProvider = $searchModel->searchAttendance(Yii::$app->request->queryParams);
        $date = date('Y-m-d', strtotime('- ' . $month . ' months', strtotime($present)));

        $dataProvider->query->andWhere([
            'a.is_sick' => Record::IS_SICK,
            'a.created_by_id' => $id
        ]);

        $present = date('Y-m');
        $date = date("Y-m-d", strtotime("-{$month} month", strtotime($present)));
        if ($month == '1') {
            $date = date('Y-m-d', strtotime('-30 days' . date('Y-m-d')));
        }

        $dataProvider->query->andWhere([
            '>=',
            'a.day',
            $date
        ]);

        $this->updateMenuItems();

        return $this->render('_sick', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionMonthwiseAttendance($id, $month = 1)
    {
        $searchModel = new RecordSearch();
        $params = Yii::$app->request->queryParams;
        if (is_numeric($id)) {
            $user = User::findOne($id);
            if (is_null($user)) {
                throw new NotFoundHttpException('The requested user does not exist.');
            }
            $searchModel->user_id = $user->id;
            $params['Record']['user_id'] = $user->id;
        }
        $present = date('Y-m');
        $date = date("Y-m-d", strtotime("-{$month} month", strtotime($present)));
        if ($month == '1') {
            $date = date('Y-m-d', strtotime('-30 days' . date('Y-m-d')));
        }

        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andWhere([
            '>=',
            'a.day',
            $date
        ]);
        $this->updateMenuItems($searchModel);
        return $this->renderAjax('_attendance-list', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'month' => $month,
            'menu' => $this->menu['add']
        ]);
    }

    /**
     * Displays a single LeaveRequest model.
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
     * Creates a new LeaveRequest model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd(/* $id*/)
    {
        $model = new LeaveRequest();
        $model->loadDefaultValues();
        $model->state_id = LeaveRequest::STATE_PENDING;
        $model->is_shortleave = false;
        $current_date = date('Y-m-d');
        $model->checkRelatedData([
            'created_by_id' => User::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            $new_date = $post['LeaveRequest']['start_date'];
            $is_halfday = $post['LeaveRequest']['is_halfday'];

            $dates = explode(",", $new_date);
            $count = count($dates);
            if ($count > 15) {
                Yii::$app->session->setFlash('error', "You are only allowed to add maximum 15 days leave.");
                return $this->render('add', [
                    'model' => $model
                ]);
            }
            if ($model->is_halfday && $count > 1) {
                \Yii::$app->session->setFlash('danger', 'You are not allowed to select multiple dates for half day.');
                return $this->render('add', [
                    'model' => $model
                ]);
            }
            foreach ($dates as $key => $date) {
                if ($key != 0) {
                    if (strtotime($date . '-1 day') != strtotime($dates[$key - 1])) {
                        $previousDay = date('l', strtotime($date . '-1 day'));
                        if (! in_array($previousDay, [
                            'Sunday',
                            'Saturday'
                        ])) {
                            // skips the continous leaves check if the missing date is holiday
                            if (! Holiday::isHoliday(date('Y-m-d', strtotime("-1 day", strtotime($date))))) {
                                if (strtotime($dates[$key - 1]) > strtotime($date)) {
                                    Yii::$app->session->setFlash('error', "You are only allowed to add Leave in Incremental Order Only");
                                    return $this->render('add', [
                                        'model' => $model
                                    ]);
                                }
                                Yii::$app->session->setFlash('error', "You are only allowed to add consecutive Leaves");
                                return $this->render('add', [
                                    'model' => $model
                                ]);
                            }
                        }
                    }
                }
                $holiday = Holiday::find()->where([
                    'day' => $date
                ])
                    ->andWhere([
                    'is_working' => Holiday::IS_NOT_WORKING
                ])
                    ->one();
                if ($holiday) {
                    Yii::$app->session->setFlash('error', "Holiday for the date: $date already exist");
                    return $this->render('add', [
                        'model' => $model
                    ]);
                }
            }
            $end_date = ArrayHelper::getValue($dates, ($count - 1));
            if (! ($is_halfday)) {
                $havetoapplyon = date('Y-m-d', strtotime($dates[0] . ' - 3 day'));
                $model->start_date = $new_date;
                $model->end_date = $end_date;
                if ($model->save()) {
                    if ($current_date <= $havetoapplyon) {
                        Yii::$app->session->setFlash('success', 'Your leave request has been applied successfully!');
                    } else {
                        Yii::$app->session->setFlash('success', 'You must apply 3 days before.');
                    }
                    return $this->redirect($model->getUrl());
                }
            } elseif ($is_halfday) {
                $havetoapplyon = date('Y-m-d', strtotime($new_date . ' -1 day'));

                $model->start_date = $new_date;
                if ($model->save()) {
                    if ($current_date <= $havetoapplyon) {
                        Yii::$app->session->setFlash('success', 'Your leave request has been applied successfully!');
                    } else {
                        Yii::$app->session->setFlash('success', 'You must apply 1 day before.');
                    }
                    return $this->redirect($model->getUrl());
                }
            }
        }

        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing LeaveRequest model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = 'update';
        $current_date = date('Y-m-d');
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if (! ($model->isEditAllowed()))
            throw new HttpException(403, Yii::t('app', 'You are not allowed to Update Approved Leaves.'));

        if ($model->load($post)) {
            $new_date = $post['LeaveRequest']['start_date'];
            $is_halfday = $post['LeaveRequest']['is_halfday'];
            $dates = explode(",", $new_date);
            $count = count($dates);
            foreach ($dates as $date) {
                $holiday = Holiday::find()->where([
                    'day' => $date
                ])
                    ->andWhere([
                    'is_working' => Holiday::IS_NOT_WORKING
                ])
                    ->one();
                if ($holiday) {
                    Yii::$app->session->setFlash('error', "Holiday for the date: $date already exist");
                    return $this->render('update', [
                        'model' => $model
                    ]);
                }
            }
            $end_date = ArrayHelper::getValue($dates, ($count - 1));

            if (! ($is_halfday)) {
                $havetoapplyon = date('Y-m-d', strtotime($dates[0] . ' - 3 day'));
                $model->start_date = $new_date;
                $model->is_halfday = LeaveRequest::IS_HALF_DAY_NO;
                $model->end_date = $end_date;
                if ($model->save()) {
                    if ($current_date <= $havetoapplyon) {
                        Yii::$app->session->setFlash('success', 'Your leave request has been updated successfully!');
                    } else {
                        Yii::$app->session->setFlash('success', 'You must apply 3 days before.');
                    }
                    return $this->redirect($model->getUrl());
                }
            } elseif ($is_halfday) {
                $havetoapplyon = date('Y-m-d', strtotime($new_date . ' -1 day'));
                $model->start_date = $new_date;
                $model->is_halfday = LeaveRequest::IS_HALF_DAY_YES;
                if ($model->save()) {
                    if ($current_date <= $havetoapplyon) {
                        Yii::$app->session->setFlash('success', 'Your leave request has been update successfully!');
                    } else {
                        Yii::$app->session->setFlash('success', 'You must apply 1 day before.');
                    }
                    return $this->redirect($model->getUrl());
                }
            }
        }

        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    public function actionClone($id)
    {
        $old = $this->findModel($id);
        $model = new LeaveRequest();
        $model->loadDefaultValues();
        $model->state_id = LeaveRequest::STATE_PENDING;

        $model->start_date = $old->start_date;

        $model->end_date = $old->end_date;

        $model->is_halfday = $old->is_halfday;

        $model->is_shortleave = $old->is_shortleave;

        $model->type_id = $old->type_id;

        $model->description = $old->description;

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
     * Deletes an existing LeaveRequest model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionCancel($id)
    {
        $model = $this->findModel($id);
        if ($model->state_id == LeaveRequest::STATE_PENDING && $model->created_by_id == \Yii::$app->user->identity->id) {
            $model->state_id = LeaveRequest::STATE_CANCELLED;

            if ($model->save()) {
                $model->updateHistory("Leave request cancelled by" . $model->createdBy . " on " . date('Y-m-d'));
            }
            return $this->redirect($model->getUrl('view'));
        }
        $model->addError('start_date', 'Approved leave Cannot be updated');
        return $this->redirect($model->getUrl('view'));
    }

    /**
     * Deletes an existing LeaveRequest model.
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
     * Truncate an existing LeaveRequest model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = LeaveRequest::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            LeaveRequest::truncate();
        }
        \Yii::$app->session->setFlash('success', 'LeaveRequest Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the LeaveRequest model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return LeaveRequest the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = LeaveRequest::findOne($id)) !== null) {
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
            case 'pending':
            case 'my':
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
                        // 'visible' => User::isAdmin ()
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
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;
            case 'monthwise-attendance':
                if (isset($model->user_id)) {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add',
                            'id' => $model->user_id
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
                        'visible' => User::isAdmin()
                    ];
                    if ($model != null) {
                        $this->menu['cancel'] = [
                            'label' => 'Cancel Leave',
                            'title' => Yii::t('app', 'Cancel Leave'),
                            'url' => $model->getUrl('cancel'),
                            'class' => 'btn btn-danger',
                            'visible' => ($model->state_id == LeaveRequest::STATE_PENDING && $model->my())
                        ];

                        $this->menu['clone'] = [
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ]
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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $status = LeaveRequest::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }
}