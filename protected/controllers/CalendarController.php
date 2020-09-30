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
namespace app\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\Calendar;
use app\models\User;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\employee\models\Profile;
use app\modules\pms\models\Task;
use app\modules\pms\models\Team;
use app\modules\training\models\Attendee;
use app\modules\training\models\Session;
use Yii;
use yii2fullcalendar\models\Event;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\base\RandomColor;
use yii\helpers\Url;

/**
 * CalendarController implements the CRUD actions for Calendar model.
 */
class CalendarController extends TController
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
                            'index',
                            'my',
                            'add',
                            'view',
                            'ajax',
                            'review',
                            'training'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ],
                    [
                        'actions' => [
                            'update',
                            'delete'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ]
                ]
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => [
                        'post'
                    ]
                ]
            ]
        ];
    }

    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Lists all Calendar models.
     *
     * @return mixed
     */
    public function actionMy()
    {
        $projects = Team::find();
        $events = [];
        $projects->andWhere([
            'user_id' => \Yii::$app->user->id
        ]);

        if ($projects != null) {
            foreach ($projects->each() as $model) {

                $event = new Event();
                $event->id = $model->project->id;
                $event->title = "End: " . $model->project;
                $event->url = $model->project->url;
                $event->start = date('Y-m-d', strtotime($model->project->planned_end_date));
                $event->backgroundColor = "#fa5604";
                $event->borderColor = "#fa5604";
                $events[] = $event;
            }
            foreach ($projects->each() as $model) {

                $event = new Event();
                $event->id = $model->project->id;
                $event->title = "Start: " . $model->project;
                $event->url = $model->project->url;
                $event->start = date('Y-m-d', strtotime($model->project->planned_start_date));
                $event->backgroundColor = "#228B22";
                $event->borderColor = "#228B22";
                $events[] = $event;
            }
        }
        $query = Task::find()->where([
            'in',
            'state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS
            ]
        ]);

        $query->andWhere([
            'assign_to_id' => \Yii::$app->user->id
        ]);

        if ($query != null) {
            foreach ($query->each() as $model) {

                $event = new Event();
                $event->id = $model->id;
                $event->title = ' Task: ' . $model->title;
                $event->url = $model->url;
                $event->start = date('Y-m-d', strtotime($model->end_date));
                $event->backgroundColor = "#FF9966";
                $event->borderColor = "#FF9966";
                $events[] = $event;
            }
        }

        $now = strtotime(date('Y-m', strtotime('last month')));
        $month_end = date('Y-m-t', strtotime('+ 1 month'));
        $month_start = date('Y-m-d', $now);

        $query = LeaveRequest::find()->where([
            'or',
            [
                'state_id' => LeaveRequest::STATE_APPROVED
            ],
            [
                'created_by_id' => Yii::$app->user->id
            ]
        ])->orwhere([
            'between',
            'start_date',
            $month_start,
            $month_end
        ]);

        $query->andWhere([
            'created_by_id' => \Yii::$app->user->id
        ]);
        $leaves = $query->one();

        if ($leaves != null) {
            $dates = explode(',', $leaves->start_date);
            foreach ($dates as $date) {
                $date = trim($date);
                if ($leaves->createdBy != null && strtotime($date) >= strtotime($month_start) && strtotime($date) <= strtotime($month_end)) {

                    $dept = $leaves->createdBy->department;
                    $full_name = $leaves->createdBy->full_name;

                    if ($dept != null) {
                        $name = ' Leave: ' . $full_name . ' [' . $dept . ']';
                    } else {
                        $name = ' Leave: ' . $full_name;
                    }

                    if ($leaves->is_halfday == 1) {
                        $title = $name . ' (H)';
                    } elseif ($leaves->is_shortleave == 1) {
                        $title = $name . ' (S)';
                    } else {
                        $title = $name;
                    }
                    $events[] = [
                        'title' => $title,
                        'start' => $date,
                        'url' => $leaves->getUrl(),
                        'backgroundColor' => $this->getColor($leaves->state_id)
                    ];
                }
            }
        }

        $query2 = Record::find()->where([
            'day' => date('Y-m-d')
        ])->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_ABSENT,
                Record::STATE_UNAPPROVED_HD
            ]
        ]);

        $query2->andWhere([
            'created_by_id' => \Yii::$app->user->id
        ]);

        $attendances = $query2->one();

        if ($attendances != null) {

            if (strtotime($attendances) >= strtotime($month_start) && strtotime($attendances) <= strtotime($month_end)) {

                if ($attendances->state_id == Record::STATE_UNAPPROVED_HD) {
                    $events[] = array(
                        'title' => $attendances->user->full_name . ' (H)' . "[" . $attendances->user->department . "]",
                        'start' => $attendances->day,
                        'url' => $attendances->getUrl(),
                        'backgroundColor' => "#ff4c4c"
                    );
                } else {
                    $events[] = array(
                        'title' => $attendances->user->full_name . " [" . $attendances->user->department . "]",
                        'start' => $attendances->day,
                        'url' => $attendances->getUrl(),
                        'backgroundColor' => "#ff4c4c"
                    );
                }
            }
        }

        $cur_year = date('Y');
        $query = Profile::find()->where([
            '>=',
            'MONTH(`date_of_birth`)',
            'date("m")'
        ]);
        $query->andWhere([
            'id' => \Yii::$app->user->id
        ]);

        $users = $query->one();

        if ($users != null && $users->state_id == User::STATE_ACTIVE) {
            $events[] = [
                'title' => 'Birthday : ' . $users->full_name,
                'start' => date($cur_year . '-m-d', strtotime($users->date_of_birth)),
                'allDay' => true,
                'url' => $users->getUrl()
            ];
        }

        $query = Attendee::find()->where([
            'in',
            'state_id',
            [
                Session::STATE_SCHEDULED
            ]
        ]);

        $query->andWhere([
            'user_id' => \Yii::$app->user->id
        ]);

        foreach ($query->each() as $model) {
            $event = new Event();
            $event->id = $model->session->id;
            $event->title = $model->session->getState() . '  :  ' . $model->session->title . ' [ ' . $model->session->trainer->full_name . ' ] ';
            $event->url = $model->session->url;
            $event->start = date('Y-m-d', strtotime($model->session->date));
            $event->backgroundColor = "#6699FF";
            $events[] = $event;
        }

        $this->updateMenuItems();
        return $this->render('all', [
            'events' => $events
        ]);
    }

    /**
     * Lists all birtday Calendar models.
     *
     * @return mixed
     */
    public function actionTraining($y = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        $training = Session::findActive()->andWhere([
            'state_id' => Session::STATE_SCHEDULED
        ]);
        $events = [];
        foreach ($training->each() as $model) {
            $event = new Event();
            $event->id = $model->id;
            $event->title = "[" . $model->department.' ]'. ' [ ' . $model->trainer->full_name . ' ] ';
            $event->url = $model->url;
            $event->start = $model->date;
            $event->backgroundColor = RandomColor::fromText($model);
            $events[] = $event;
        }
        $this->updateItems($y);
        return $this->render('training', [
            'events' => $events,
            'y' => $y
        ]);
    }

    
    protected function updateItems($y = null)
    {
        $current = $y !== null ? strtotime($y . '-01') : time();
        
        $prev = date('Y-m', strtotime('-1 month', $current));
        $next = date('Y-m', strtotime('+1 month', $current));
        $this->menu['prev'] = array(
            'label' => '<span class="glyphicon glyphicon-chevron-left"></span>',
            'title' => Yii::t('app', $prev),
            'url' => Url::current([
                'y' => $prev
            ])
            // 'visible' => User::isAdmin ()
        );
        $this->menu['next'] = array(
            'label' => '<span class="glyphicon glyphicon-chevron-right"></span>',
            'title' => Yii::t('app', $next),
            'url' => Url::current([
                'y' => $next
            ])
            // 'visible' => User::isAdmin ()
        );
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

    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new Calendar model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd()
    {
        $model = new Calendar();
        $model->loadDefaultValues();
        // $model->state_id = Calendar::STATE_ACTIVE;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect([
                'view',
                'id' => $model->id
            ]);
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Calendar model.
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
            return $this->redirect([
                'view',
                'id' => $model->id
            ]);
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Calendar model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        $model->delete();
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Calendar model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Calendar the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Calendar::findOne($id)) !== null) {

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
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    );
                }
                break;
            case 'index':
                {
                    /*
                     * $this->menu ['add'] = array (
                     * 'label' => '<span class="glyphicon glyphicon-plus"></span>',
                     * 'title' => Yii::t ( 'app', 'Add' ),
                     * 'url' => [
                     * 'add'
                     * ],
                     * // 'visible' => User::isAdmin ()
                     * );
                     */
                }
                break;
            case 'update':
                {
                    $this->menu['add'] = array(
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    );
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    );
                }
                break;
            default:
            case 'view':
                {
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    );
                    if ($model != null) {
                        $this->menu['update'] = array(
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => [
                                'update',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['delete'] = array(
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => [
                                'delete',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );
                    }
                }
        }
    }
}

