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
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\attendance\models\Holiday;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\attendance\models\search\Record as RecordSearch;
use app\modules\company\models\Company;
use app\modules\employee\models\Profile;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\data\ArrayDataProvider;
use app\modules\employee\models\Roaster;
use yii\helpers\VarDumper;

/**
 * RecordController implements the CRUD actions for Record model.
 */
class RecordController extends TController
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
                            'add',
                            'update',
                            'ajax',
                            'sheet',
                            'today',
                            'export',
                            'mark',
                            'download-pdf',
                            'sync-attendence',
                            'sync-user-attendance',
                            'index',
                            'calendar',
                            'report',
                            'monthly-report',
                            'calendar-events',
                            'preview-report',
                            'absent-report',
                            'attendance-record',
                            'updation-report',
                            'export-monthly-report',
                            'attendance-report'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'unlock',
                            'sick'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=5000'
                        ],
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'ajax',
                            'user',
                            'record-user',
                            'view'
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
     * Lists all Record models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $company_id = Yii::$app->user->company;

        $searchModel = new RecordSearch();

        $searchModel->company_id = $company_id;

        $dataProvider = $searchModel->searchAttendance(Yii::$app->request->queryParams);
        $this->updateMenuItems();

        return $this->render('companies', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Record models.
     *
     * @return mixed
     */
    public function actionUser($id = null)
    {
        $searchModel = new RecordSearch();

        $dataProvider = $searchModel->searchAttendance(Yii::$app->request->queryParams);

        if (! (User::isAdmin() || User::hasRole('HR')) || $id == null) {
            $id = Yii::$app->user->id;
        }
        $searchModel->user_id = $id;
        $dataProvider->query->andWhere([
            'user_id' => $id
        ]);

        $this->updateMenuItems();

        return $this->render('user', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionRecordUser($id)
    {
        $company_id = Yii::$app->user->company;
        $searchModel = new RecordSearch();
        $searchModel->company_id = $company_id;
        $searchModel->user_id = $id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'user_id' => $id
        ]);
        $dataProvider->query->andWhere([
            '<=',
            'day',
            date('Y-m-d')
        ])->orderBy('day DESC');

        $this->updateMenuItems($searchModel);

        return $this->render('_ajax-grid', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Record model.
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
     * Creates a new Record model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd()
    {
        $model = new Record();
        $model->loadDefaultValues();
        $model->state_id = Record::STATE_PRESENT;
        $model->checkRelatedData([
            'created_by_id' => User::class,
            'user_id' => User::class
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

    public function actionCalendar()
    {
        $events = [];
        $now = strtotime(date('Y-m', strtotime('last month')));
        $month_end = date('Y-m-t', strtotime('+ 1 month'));
        $month_start = date('Y-m-d', $now);

        // leave
        $leaves = LeaveRequest::findActive(LeaveRequest::STATE_APPROVED)->orwhere([
            'between',
            'start_date',
            $month_start,
            $month_end
        ]);

        if ($leaves != null) {
            foreach ($leaves->each() as $key => $day) {
                $dates = explode(',', $day->start_date);
                foreach ($dates as $date) {
                    $date = trim($date);
                    if ($day->createdBy != null && strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {

                        $dept = $day->createdBy->department;
                        $full_name = $day->createdBy->full_name;

                        if ($dept != null) {
                            $name = $full_name . ' [' . $dept . ']';
                        } else {
                            $name = $full_name;
                        }

                        if ($day->is_halfday == 1) {
                            $title = $name . ' (HD)';
                        } elseif ($day->is_shortleave == 1) {
                            $title = $name . ' (SL)';
                        } else {
                            $title = $name;
                        }

                        $events[] = [
                            'title' => $title,
                            'start' => $date,
                            'url' => $day->getUrl(),
                            'backgroundColor' => $this->getColor($day->state_id)
                        ];
                    }
                }
            }
        }

        // holiday
        $holidays = Holiday::find()->where([
            'between',
            'day',
            $month_start,
            $month_end
        ]);
        if ($holidays) {
            foreach ($holidays->each() as $key => $day) {
                $dates = explode(',', $day->day);
                foreach ($dates as $date) {
                    if (strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {
                        $events[] = array(
                            'title' => 'Holiday : ' . $day->title,
                            'start' => $date,
                            'url' => $day->getUrl()
                        );
                    }
                }
            }
        }

        // attendance
        $attendances = Record::find()->where([
            'day' => date('Y-m-d')
        ])->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_ABSENT,
                Record::STATE_UNAPPROVED_HD
            ]
        ]);

        if ($attendances != null) {
            foreach ($attendances->each() as $key => $day) {
                $user = $day->createdBy;
                if ($user != null && $user->state_id == User::STATE_ACTIVE) {

                    if (strtotime($day) >= strtotime($month_start) && strtotime($day) <= strtotime($month_end)) {

                        if ($day->state_id == Record::STATE_UNAPPROVED_HD) {
                            $events[] = array(
                                'title' => $day->user->full_name . ' (H)' . "[" . $day->user->department . "]",
                                'start' => $day->day,
                                'url' => $day->getUrl(),
                                'backgroundColor' => "#ff4c4c"
                            );
                        } else {
                            $events[] = array(
                                'title' => $day->user->full_name . " [" . $day->user->department . "]",
                                'start' => $day->day,
                                'url' => $day->getUrl(),
                                'backgroundColor' => "#ff4c4c"
                            );
                        }
                    }
                }
            }
        }

        $this->updateMenuItems();
        return $this->render('calendar', [
            'events' => $events
        ]);
    }

    public function getColor($id)
    {
        $colors = array(
            LeaveRequest::STATE_PENDING => "#33a2ff",
            LeaveRequest::STATE_APPROVED => "#00C957",
            LeaveRequest::STATE_CANCELLED => "#808080",
            LeaveRequest::STATE_REJECTED => "#FF7F00"
        );

        $values = array_values($colors);
        return $values[$id % count($values)];
    }

    /**
     * Updates an existing Record model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (! ($model->isEditAllowed())) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed  to Update Verified Record'));
        }

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            if ($model->in_time != '00:00') {
                $model->in_time = strtotime($model->in_time);
                if ($model->in_time > 0) {
                    $model->state_id = Record::STATE_PRESENT;
                }
            }
            if ($model->out_time != '00:00') {
                $model->out_time = strtotime($post['Record']['out_time']);
            }
            $model->total_time = $model->out_time - $model->in_time;
            $model->getTotalTime();
            $model->getActualTime();

            $model->state_id = $model->updateAttendanceState();
            $model->type_id = Record::TYPE_MANUAL;

            if ($model->save()) {
                return $this->redirect(\Yii::$app->request->referrer);
            }
        }
        $this->updateMenuItems($model);
        $model->getInTimeOptions();
        $model->getOutTimeOptions();
        $model->in_time = ! empty($model->in_time) ? Yii::$app->formatter->asTime($model->in_time, "H:i") : '00:00';
        $model->out_time = ! empty($model->out_time) ? Yii::$app->formatter->asTime($model->out_time, "H:i") : '00:00';
        return $this->renderAjax('update', [
            'model' => $model
        ]);
    }

    public function actionReport($id)
    {
        if (! empty($id)) {

            if (($model = User::findOne($id)) !== null) {
                $profile = Profile::find()->where([
                    'id' => $id
                ])->one();
            } else {
                throw new NotFoundHttpException('The requested page does not exist.');
            }
        }

        return $this->render('report', [
            'model' => $model,
            'profile' => $profile
        ]);
    }

    /**
     * Deletes an existing Record model.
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

    public function actionUnlock($id)
    {
        $model = $this->findModel($id);

        $model->is_verified = ($model->is_verified) ? Record::IS_NOT_VERIFED : Record::IS_VERIFIED;

        if ($model->save()) {
            \Yii::$app->session->setFlash('info', 'Record updated Successfully');
        } else {
            \Yii::$app->session->setFlash('error', 'Record NOT Successfully. ' . $model->getErrorsString());
        }
        $this->redirect($model->getUrl());
    }

    /**
     * Mark as Sick or Not Sick
     *
     * @param integer $id
     */
    public function actionSick($id)
    {
        $model = $this->findModel($id);

        $model->is_sick = ($model->is_sick) ? Record::IS_NOT_SICK : Record::IS_SICK;

        if ($model->save()) {
            \Yii::$app->session->setFlash('info', 'Record updated Successfully');
        } else {
            \Yii::$app->session->setFlash('error', 'Record NOT Successfully. ' . $model->getErrorsString());
        }
        $this->redirect($model->getUrl());
    }

    /**
     * Truncate an existing Record model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Record::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Record::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Record Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Record model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Record the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Record::findOne($id)) !== null) {

            if ($accessCheck && ! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));

            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    protected function updateMenuItems($model = null, $company_id = null)
    {
        switch (\Yii::$app->controller->action->id) {

            case 'record-user': {
                    $this->menu['calendar/user'] = [
                        'label' => '<span class="glyphicon glyphicon-calendar"></span> Calender',
                        'title' => Yii::t('app', 'Calender'),
                        'url' => [
                            'calendar/user',
                            'id' => $model->user_id
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['report'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span> Report',
                        'title' => Yii::t('app', 'Report'),
                        'url' => [
                            'report',
                            'id' => $model->user_id
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;
            case 'add': {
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
            case 'user':
            case "updation-report":
            case 'calendar':
            case 'event-list':
            case 'index': {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];

                    $this->menu['attendance'] = [
                        'label' => '<span class="glyphicon glyphicon-download">Attendance Sheet</span>',
                        'title' => Yii::t('app', 'Attendance'),
                        'url' => [
                            'sheet'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];

                    $this->menu['export'] = array(
                        'label' => '<span class="glyphicon glyphicon-file">Export Monthly Sheet</span>',
                        'title' => Yii::t('app', 'Export'),
                        'url' => [
                            'export-monthly-report'
                        ]
                    );
                    $this->menu['mark'] = [
                        'label' => '<span class="glyphicon glyphicon-download"> Mark Attendance</span>',
                        'title' => Yii::t('app', 'Attendance'),
                        'url' => [
                            'mark'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];

                    $this->menu['today'] = [
                        'label' => '<span class="glyphicon glyphicon-download"> Today Attendance</span>',
                        'title' => Yii::t('app', 'Attendance'),
                        'url' => [
                            'today'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];

                    /*
                     * $this->menu['calendar'] = [
                     * 'label' => '<span class="glyphicon glyphicon-calendar"></span>',
                     * 'title' => Yii::t('app', 'Calendar'),
                     * 'url' => [
                     * 'calendar'
                     * ],
                     * 'visible' => User::isAdmin ()
                     * ];
                     */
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
            case 'update': {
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
            case 'export': {
                    $this->menu['export'] = [
                        'label' => '<i class="fa fa-print"></i> ' . Yii::t('app', 'Export'),
                        'title' => 'Export',
                        'url' => [
                            'export'
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;

            default:

            case 'view': {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment('HR') || User::hasRankGreaterThan(5000)
                    ];
                    $this->menu['sync-user-attendance'] = [
                        'label' => '<span class="glyphicon glyphicon-ok"></span> Auto Sync',
                        'title' => Yii::t('app', 'Auto Sync'),
                        'url' => [
                            'sync-user-attendance',
                            'id' => $model->id
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment('HR') || User::hasRankGreaterThan(5000)
                    ];
                    $this->menu['unlock'] = [
                        'label' => ($model->is_verified) ? Yii::t('app', 'Unlock') : Yii::t('app', 'Lock'),
                        'title' => ($model->is_verified) ? Yii::t('app', 'Unlock') : Yii::t('app', 'Lock'),
                        'url' => [
                            'unlock',
                            'id' => $model->id
                        ],
                        'visible' => User::hasRankGreaterThan(5000)
                    ];
                    $this->menu['sick'] = [
                        'label' => ($model->is_sick) ? Yii::t('app', 'Is Not Sick') : Yii::t('app', 'Sick'),
                        'title' => ($model->is_sick) ? Yii::t('app', 'Is Not Sick') : Yii::t('app', 'Sick'),
                        'url' => [
                            'sick',
                            'id' => $model->id
                        ],
                        'visible' => User::hasRankGreaterThan(5000)
                    ];
                    $this->menu['update'] = [
                        'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                        'title' => Yii::t('app', 'update'),
                        'url' => [
                            'update',
                            'id' => $model->id
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment('HR') || User::hasRankGreaterThan(5000)
                    ];
                    $this->menu['report'] = [
                        'label' => '<span class="glyphicon glyphicon-file"></span> Attendance Report',
                        'title' => Yii::t('app', 'Attendance Report'),
                        'url' => [
                            'report',
                            'id' => $model->user_id
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment('HR') || User::hasRankGreaterThan(5000)
                    ];

                    if ($model != null) {
                        $this->menu['clone'] = array(
                            'label' => '<i class="fa fa-clone"></i>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ],
                            'visible' => User::isAdmin() || User::hasDepartment('HR') || User::hasRankGreaterThan(5000)
                        );

                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete'),
                            'visible' => User::isAdmin() || User::hasDepartment('HR') || User::hasRankGreaterThan(5000)
                            // 'visible' => User::isAdmin ()
                        ];
                    }
                }
        }
    }

    public function actionSheet($company_id = 1)
    {
        $model = new Record();
        $date = date('Y-m-d');
        $model->day = date('Y-m-d');
        $get = \yii::$app->request->get();
        if (\yii::$app->request->isAjax && $model->load($get)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($get)) {
            $company_id = $model->company_id;
            $date = $get['Record']['day'];
        }
        $company = Company::findOne($company_id);
        $users = User::find()->alias('u')
            ->joinWith('profile as p')
            ->andWhere([
                'p.company_id' => $company_id,
                'u.state_id' => User::STATE_ACTIVE
            ])
            ->andWhere([
                'not in',
                'u.role_id',
                [
                    '1'
                ]
            ])
            ->orderBy('u.id ASC');
        $totalEmployee = $users->count();
        $onLeave = LeaveRequest::onLeave($date);
        $presentEmployee = $totalEmployee - $onLeave;
        return $this->render('sheet', [
            'date' => $date,
            'users' => $users,
            'company' => $company,
            'model' => $model,
            'totalEmployee' => $totalEmployee,
            'onLeave' => $onLeave,
            'presentEmployee' => $presentEmployee
        ]);
    }

    public function actionDownloadPdf($date, $id)
    {
        $company = Company::findOne($id);
        $users = User::find()->alias('u')
            ->joinWith('profile as p')
            ->andWhere([
                'u.state_id' => User::STATE_ACTIVE,
                'p.company_id' => $id
            ])
            ->andWhere([
                'not in',
                'u.role_id',
                [
                    '1'
                ]
            ])
            ->orderBy('u.id ASC');
        $totalEmployee = $users->count();
        $onLeave = LeaveRequest::onLeave($date);
        $presentEmployee = $totalEmployee - $onLeave;
        $mpdf = new TPdfWriter();
        $mpdf->setFooter('Page {PAGENO}');
        $mpdf->WriteHTML($this->renderPartial('pdf_sheet', [
            'date' => $date,
            'users' => $users,
            'company' => $company,
            'totalEmployee' => $totalEmployee,
            'onLeave' => $onLeave,
            'presentEmployee' => $presentEmployee
        ]));
        $filename = 'Atendance Sheet' . date('Y-m-d') . '.pdf';
        $mpdf->Output($filename, 'D');
        exit();
    }

    public function actionToday($company_id = null, $email = null)
    {
        $company_id = $company_id ?? Yii::$app->user->company;

        $model = new Record();
        if (is_numeric($company_id)) {

            $company = Company::findOne($company_id);
        }
        if (empty($company)) {

            $company = Company::findActive()->one();
        }

        $model->company_id = $company->id;

        $model->day = date('Y-m-d');

        $output = $this->previewReport($company, $model->day, true, $email);

        return $this->render('today-report', [
            'model' => $model,
            'output' => $output,
            'company_id' => $company_id
        ]);
    }

    public function previewReport($company, $date, $ret = false, $email = null)
    {
        $subQuery = User::find()->alias('u')
            ->joinWith('profile as p')
            ->andWhere([
                'in',
                'u.state_id',
                [
                    User::STATE_ACTIVE,
                    User::STATE_BANNED
                ]
            ]);

        $subQuery->andFilterWhere([
            'p.company_id' => $company->id
        ]);

        $subQuery->andWhere([
            'not in',
            'u.role_id',
            [
                '1',
                '100000'
            ]
        ])->select('u.id');

        $users = Record::find()->alias('r')
            ->joinWith('user as u')
            ->where([
                'r.day' => $date
            ])
            ->andWhere([
                'not in',
                'r.state_id',
                [
                    Record::STATE_PRESENT
                ]
            ])
            ->andWhere([
                'in',
                'r.user_id',
                $subQuery
            ])
            ->orderBy([
                'u.full_name' => SORT_ASC
            ]);

        $data = [
            'date' => $date,
            'users' => $users,
            'company' => $company
        ];

        $output = $this->renderPartial('today', [
            'date' => $date,
            'users' => $users,
            'company' => $company
        ]);

        if ($email) {

            $to = Yii::$app->user->identity->email;
            $from = Yii::$app->user->identity->email;
            $subject = "Todays Absent Users";
            $message = TEmailTemplateHelper::renderFile('@app/modules/attendance/template/today-report.php', [
                'data' => $data
            ]);
            EmailQueue::add([
                'from' => $from,
                'to' => $to,
                'subject' => $subject,
                'html' => $message
            ], true);
            Yii::$app->session->setFlash('success', 'Email Send Successfully');
        }
        if ($ret)
            return $output;
        return null;
    }

    public function actionExportMonthlyReport()
    {
        $model = new Record();
        $company_id = null;
        $get = Yii::$app->request->get();
        if ($model->load($get)) {
            $company_id = $model->company_id;
        }
        return $this->render('export-monthly-report', [
            'model' => $model,
            'company_id' => $company_id
        ]);
    }

    public function actionExport($company_id = null, $date = null, $user_id = null)
    {
        if ($date == null) {
            $date = date('Y-m', strtotime("last month"));
        }
        $ndate = $date . '-01';
        $month = date('m', strtotime($ndate));
        $year = date('Y', strtotime($ndate));

        $result = [];
        $data = [];
        $profile = Profile::find()->alias('p')
            ->joinWith('user as u')
            ->andWhere([
                'u.state_id' => User::STATE_ACTIVE
            ])
            ->andFilterWhere([
                'company_id' => $company_id
            ]);
        $profile->andWhere([
            '!=',
            'u.role_id',
            User::ROLE_ADMIN
        ]);

        $profile->andWhere([
            'or',
            [
                '>=',
                'exit_date',
                date('Y-m', strtotime($date)) . '-01'
            ],
            [

                'exit_date' => null
            ]
        ])->andFilterWhere([
            'u.id' => $user_id
        ]);
        if ($profile->count() < 1) {
            \Yii::$app->session->setFlash('warning', 'No data found');
            return $this->redirect(\Yii::$app->request->referrer);
        }

        foreach ($profile->each() as $user) {
            $result['user_id'] = $user->id != null ? $user->id : "";
            $result['emp_code'] = $user != null ? $user->emp_code : "";
            $result['full_name'] = $user->user->full_name;
            $result['date_of_birth'] = $user != null ? $user->date_of_birth : "";
            $result['joining_date'] = $user != null ? $user->joining_date : "";
            $result['Department'] = $user->user->department != null ? $user->user->department : null;
            $result['Designation'] = $user != null ? $user->designation : "Trainee";

            $result['Current Status'] = $user->getIsUserExitInProgress() ? "Resigned" : $user->getState();
            if ($user->user->isAfterJoinDate($year, $month)) {
                $result['Current Status'] = "New Joinee";
            }
            $number = cal_days_in_month(CAL_GREGORIAN, $month, $year);
            for ($i = 1; $i <= $number; $i++) {
                $date = sprintf("%s-%s-%02d", $year, $month, $i);
                $dayName = date('D', strtotime($date));
                $result[$i . '-' . $dayName] = Record::getAttandanceStateLetter($date, $user);
            }

            $result['Present'] = $user->user->getPresentDays($month, $year);
            $result['WeeklyOff'] = $user->user->getWeeklyOff($month, $year);
            $result['OfficialOff'] = $user->user->getOfficialOff($month, $year);
            $result['Leaves'] = $user->user->getTotalLeaves($month, $year);
            $result['ExtraPayable'] = $user->user->getExtraPayable($month, $year);
            // $result['ExtraNotPayable'] = $user->user->getExtraNotPayable($month, $year);
            $result['Total Days Of Month'] = $user->user->getTotalDays($month, $year);
            $result['Total Paid Days'] = $result['Total Days Of Month'] + $result['ExtraPayable'];
            $salary = $user->user->lastSalary();
            $result['Salary'] = $salary != null ? $salary->in_hand : "";

            $result['CTC'] = $salary != null ? $salary->ctc : "";
            $data[] = $result;
        }
        $dataProvider = new ArrayDataProvider([
            'allModels' => $data
        ]);

        return $this->render('export', [
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSyncAttendence($date)
    {
        $query = Record::find()->alias('a')
            ->joinwith('user as u')
            ->where([
                'day' => $date
            ]);

        foreach ($query->each() as $record) {
            $record->syncUserAttendance();
        }

        \Yii::$app->session->setFlash('info', 'Record Synced ' . $query->count());
        return $this->redirect([
            'index'
        ]);
    }

    public function actionSyncUserAttendance($id)
    {
        $model = $this->findModel($id);
        $model->type_id = Record::TYPE_AUTO;
        $msg = $model->syncUserAttendance();

        Yii::$app->session->setFlash('info', $msg);
        $this->redirect($model->getUrl());
    }

    public function actionMark($date = null, $user_id = null, $cid = null)
    {
        $model = new Record();
        $searchModel = new RecordSearch();
        $params = \Yii::$app->request->queryParams;
        $post = Yii::$app->request->post();

        if (isset($post['sync'])) {
            return $this->redirect([
                'sync-attendence',
                'date' => $post['Record']['day']
            ]);
        }
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        $searchModel->company_id = $cid;
        if (isset($post['Record']['day'])) {
            $date = $post['Record']['day'];
            $params['Record']['day'] = $date;
        }
        if ($user_id != null) {
            $user = User::findOne($user_id);
            $model->user_id = $user->id;
        }
        if ($date != null) {
            $model->day = $date;
            $profile = Profile::findActive()->andFilterWhere([
                'company_id' => $cid
            ]);
            if (! empty($profile)) {
                foreach ($profile->each() as $user) {
                    $user = User::find()->where([
                        'id' => $user->id,
                        'state_id' => User::STATE_ACTIVE
                    ])
                        ->andWhere([
                            '!=',
                            'role_id',
                            User::ROLE_ADMIN
                        ])
                        ->one();
                    if (! empty($user)) {
                        Record::mark($date, $user);
                    }
                }
            }
        }
        $dataProvider = $searchModel->search($params);
        return $this->render('mark', [
            'model' => $model,
            'date' => $date,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionMonthlyReport($date, $user_id)
    {
        if ($date != null)
            $date = date('Y-m-d', strtotime($date . '-01'));

        if (! empty($user_id)) {
            $user = User::findOne($user_id);
            if ($user == null) {
                throw new NotFoundHttpException('The requested User does not exist.');
            }
        }

        return $this->render('monthly-report', [
            'date' => $date,
            'user_id' => $user_id
        ]);
    }

    public function actionCalendarEvents($date, $user_id)
    {
        \Yii::$app->response->format = 'json';

        $start_date = date('Y-m-d', $date);
        $end_date = date('Y-m-t', $date);

        $query = Record::find()->where([
            'user_id' => $user_id
        ])
            ->andWhere([
                '>=',
                'day',
                $start_date
            ])
            ->andWhere([
                '<=',
                'day',
                $end_date
            ]);
        $data = [];
        foreach ($query->each() as $event) {
            $data[] = [
                'title' => $event->getState() . ' ( ' . $event->getTotalWorkHours() . ' )',
                'start' => $event->day,
                'backgroundColor' => $this->getAttendenceColor($event->state_id)
            ];
        }
        return $data;
    }

    public function getAttendenceColor($event)
    {
        $colors = array(
            Record::STATE_ABSENT => "red",
            Record::STATE_PRESENT => "black",
            Record::STATE_OFFICIAL_OFF => "",
            Record::STATE_LEAVE => "green",
            Record::STATE_HALFDAY => "blue",
            Record::STATE_SHORTLEAVE => "brown",
            Record::STATE_REVIEW => "orange"
        );

        $values = array_values($colors);
        return $values[$event % count($values)];
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $status = Record::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    public function actionAbsentReport()
    {
        return $this->render('absent-report');
    }

    public function actionAttendanceRecord($date = 30)
    {
        $date = date('Y-m-d', strtotime('-' . $date . ' days'));
        $searchModel = new \app\modules\employee\models\search\Profile();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        $dataProvider->pagination->pageSize = 30;
        $dataProvider->query->andWhere([
            'state_id' => Profile::STATE_ACTIVE,
            'exit_date' => null
        ]);

        return $this->render('attendance-report', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'date' => $date
        ]);
    }

    /**
     * User Attendance Report for showing Absent,Present,Leave and sick Data
     *
     * @param number $date
     * @return string
     */
    public function actionAttendanceReport($duration = 1, $date = null)
    {
        $company_id = Yii::$app->user->company;

        if ($date == null) {
            $date = date('Y-m-d', strtotime('-' . ($duration - 1) . ' days'));
        }

        $d_end = new \DateTime($date);

        // Cannot add +1 day in end_date for daily record
        if ($duration > 1) {
            $d_end->modify('+' . $duration . ' day');
        }
        $asc_dates = [];

        $asc_dates[] = $date;
        $asc_dates[] = $d_end->format('Y-m-d');

        $searchModel = new \app\models\search\User();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'in',
            'u.state_id',
            [
                User::STATE_ACTIVE,
                User::STATE_BANNED
            ]
        ]);

        return $this->render('user-attendance-report', [
            'duration' => $duration,
            'company_id' => $company_id,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'dates' => $asc_dates,
            'date' => $date
        ]);
    }

    /**
     * Creating Report for update attendance record of last day
     */
    public function actionUpdationReport()
    {
        $searchModel = new RecordSearch();
        $dataProvider = $searchModel->searchAttendance(Yii::$app->request->queryParams);
        $subQuery = Record::find()->select('id')->where([
            'type_id' => Record::TYPE_MANUAL
        ]);

        $dataProvider->query->andWhere([
            'in',
            'a.id',
            $subQuery
        ]);

        $this->updateMenuItems();
        return $this->render('updation-report', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }
}
