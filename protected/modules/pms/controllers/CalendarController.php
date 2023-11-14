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

use app\base\RandomColor;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\employee\models\Profile;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Project;
use app\modules\pms\models\ReleaseSheetItem;
use app\modules\pms\models\Task;
use app\modules\pms\models\Team;
use app\modules\training\models\Attendee;
use app\modules\training\models\Session;
use Yii;
use yii2fullcalendar\models\Event;
use yii\helpers\Url;
use app\modules\pms\models\Meeting;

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
                            'my',
                            'my-record',
                            'project',
                            'release',
                            'index',
                            'invoice',
                            'milestone',
                            'task',
                            'meeting'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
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

    public function actionIndex($id = null)
    {
        return $this->render('index', [
            'id' => $id
        ]);
    }

    /**
     * My Records
     *
     * @param integer $y
     * @return string
     */
    public function actionMyRecord($y = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        $y = date('Y-m', strtotime($y));

        // Releases
        $projectsQuery = Team::find()->alias('t')
            ->joinWith('project as p')
            ->select('t.project_id');
        $events = [];
        $projectsQuery->andWhere([
            'user_id' => \Yii::$app->user->id
        ])->andWhere([
            'in',
            'p.state_id',
            [
                Project::STATE_PLAN,
                Project::STATE_DEV,
                Project::STATE_MAINTANCE,
                Project::STATE_PLAN
            ]
        ]);
        $projectsQuery->andWhere([
            't.user_id' => \Yii::$app->user->id
        ]);
        $releaseQuery = ReleaseSheetItem::find()->alias('r')->where([
            'in',
            'r.project_id',
            $projectsQuery
        ]);
        $releaseQuery->andWhere([
            'in',
            'state_id',
            [
                ReleaseSheetItem::STATE_RELEASED,
                ReleaseSheetItem::STATE_PENDING
            ]
        ]);
        $releaseQuery->andWhere([
            'like',
            'release_date',
            $y
        ]);

        foreach ($releaseQuery->each() as $model) {
            $event = new Event();
            $event->id = $model->project->id;
            $event->title = $model->platform . ' : ' . $model->project;
            $event->url = $model->url;
            $event->start = date('Y-m-d', strtotime($model->release_date));
            $event->backgroundColor = $model->state_id == ReleaseSheetItem::STATE_RELEASED ? "#008000" : "#fa5604";
            $event->borderColor = "#fa5604";
            $events[] = $event;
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
            'like',
            'planned_end_date',
            $y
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
                $event->start = date('Y-m-d', strtotime($model->planned_end_date));
                $event->backgroundColor = "#FF9966";
                $event->borderColor = "#FF9966";
                $events[] = $event;
            }
        }

        $now = strtotime(date('Y-m', strtotime('last month')));
        $month_end = date('Y-m-t', strtotime('+ 1 month'));
        $month_start = date('Y-m-d', $now);

        // Leave Requests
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
            'like',
            'end_date',
            $y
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

        // Attendance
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
            'like',
            'day',
            $y
        ]);
        $query2->andWhere([
            'user_id' => \Yii::$app->user->id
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

        // Birthday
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

        // Trainings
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

        $this->updateItems($y);
        return $this->render('my-record', [
            'events' => $events,
            'y' => $y
        ]);
    }

    public function actionMy($y = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        $y = date('Y-m', strtotime($y));

        $projectsQuery = Team::find()->alias('t')
            ->joinWith('project as p')
            ->select('t.project_id');
        $events = [];
        $projectsQuery->andWhere([
            'user_id' => \Yii::$app->user->id
        ])->andWhere([
            'in',
            'p.state_id',
            [
                Project::STATE_PLAN,
                Project::STATE_DEV,
                Project::STATE_MAINTANCE,
                Project::STATE_PLAN
            ]
        ]);
        $projectsQuery->andWhere([
            't.user_id' => \Yii::$app->user->id
        ]);
        $releaseQuery = ReleaseSheetItem::find()->alias('r')->where([
            'in',
            'r.project_id',
            $projectsQuery
        ]);
        $releaseQuery->andWhere([
            'in',
            'state_id',
            [
                ReleaseSheetItem::STATE_RELEASED,
                ReleaseSheetItem::STATE_PENDING
            ]
        ]);
        $releaseQuery->andWhere([
            'like',
            'release_date',
            $y
        ]);

        foreach ($releaseQuery->each() as $model) {
            $event = new Event();
            $event->id = $model->project->id;
            $event->title = $model->platform . ' : ' . $model->project;
            $event->url = $model->url;
            $event->start = date('Y-m-d', strtotime($model->release_date));
            $event->backgroundColor = $model->state_id == ReleaseSheetItem::STATE_RELEASED ? "#008000" : "#fa5604";
            $event->borderColor = "#fa5604";
            $events[] = $event;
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
            'like',
            'planned_end_date',
            $y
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
                $event->start = date('Y-m-d', strtotime($model->planned_end_date));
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
            'like',
            'end_date',
            $y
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
            'like',
            'day',
            $y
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

        $this->updateItems($y);
        return $this->render('my', [
            'events' => $events,
            'y' => $y
        ]);
    }

    /**
     * Lists all Project models.
     *
     * @return mixed
     */
    public function actionProject($y = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }

        $y = date('Y-m', strtotime($y));

        $projects = Project::find()->where([
            'in',
            'state_id',
            [
                Project::STATE_DEV,
                Project::STATE_PLAN,
                Project::STATE_MAINTANCE
            ]
        ])->cache(10);
        $projects->andWhere([
            '>',
            'DATE(planned_end_date)',
            $y . '-01'
        ]);
        $events = [];
        foreach ($projects->each() as $model) {

            $event = new Event();
            $event->id = $model->id;
            $event->title = "Project" . $model . '[' . $model->getState() . ']';
            $event->url = $model->url;
            $event->start = $model->planned_end_date;
            $event->backgroundColor = RandomColor::fromText($model);
            $events[] = $event;
        }

        $query = Invoice::find()->where([
            'in',
            'state_id',
            [
                Invoice::STATE_DRAFT,
                Invoice::STATE_SUBMITTED
            ]
        ])->andWhere([
            'like',
            'invoiced_on',
            $y
        ]);

        foreach ($query->each() as $model) {
            $event = new Event();
            $event->id = $model->id;
            $event->title = ' Invoice: ' . $model->project->title;
            $event->url = $model->url;
            $event->start = $model->invoiced_on;
            $event->backgroundColor = "#DC8C8C";
            $events[] = $event;
        }

        $query = ReleaseSheetItem::find()->where([
            'in',
            'state_id',
            [
                ReleaseSheetItem::STATE_RELEASED,
                ReleaseSheetItem::STATE_PENDING
            ]
        ])->andWhere([
            'like',
            'release_date',
            $y
        ]);
        foreach ($query->each() as $model) {

            $event = new Event();
            $event->id = $model->id;
            $event->title = $model->project . ' : ' . $model->platform;
            $event->url = $model->url;
            $event->start = $model->release_date;
            $event->backgroundColor = $model->state_id == ReleaseSheetItem::STATE_RELEASED ? "#008000" : "#fa5604";
            $events[] = $event;
        }
        $query = Milestone::find()->where([
            'in',
            'state_id',
            [
                Milestone::STATE_NSY,
                Milestone::STATE_ONGOING
            ]
        ])->andWhere([
            'like',
            'planned_end_date',
            $y
        ]);
        foreach ($query->each() as $model) {
            $event = new Event();
            $event->id = $model->id;
            $event->title = 'End: ' . $model;
            $event->url = $model->url;
            $event->start = $model->planned_end_date;
            $event->backgroundColor = "#FF952B";
            $events[] = $event;
        }

        foreach ($query->each() as $model) {
            $event = new Event();
            $event->id = $model->id;
            $event->title = 'Start: ' . $model;
            $event->url = $model->url;
            $event->start = $model->planned_start_date;
            $event->backgroundColor = "#6B8E23";
            $events[] = $event;
        }

        $projects = Project::findActive();

        foreach ($projects->each() as $model) {

            $event = new Event();
            $event->id = $model->id;
            $event->title = "End: " . $model;
            $event->url = $model->url;
            $event->start = $model->planned_end_date;
            $event->backgroundColor = "#fa5604";
            $events[] = $event;
        }
        foreach ($projects->each() as $model) {

            $event = new Event();
            $event->id = $model->id;
            $event->title = "Start: " . $model;
            $event->url = $model->url;
            $event->start = $model->planned_start_date;
            $event->backgroundColor = "#228B22";
            $events[] = $event;
        }
        $this->updateItems($y);
        return $this->render('calendar', [
            'events' => $events,
            'y' => $y
        ]);
    }

    /**
     * Lists all Project models.
     *
     * @return mixed
     */
    public function actionRelease($y = null, $id = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }

        $events = [];

        $query = ReleaseSheetItem::find()->where([
            'in',
            'state_id',
            [
                ReleaseSheetItem::STATE_RELEASED,
                ReleaseSheetItem::STATE_PENDING
            ]
        ])->andWhere([
            'like',
            'release_date',
            $y
        ]);

        if ($id) {
            $query->andWhere([
                'project_id' => $id
            ]);
        }

        foreach ($query->each() as $model) {

            $event = new Event();
            $event->id = $model->id;
            $event->title = $model->project . ' : ' . $model->platform;
            $event->url = $model->url;
            $event->start = $model->release_date;
            $event->backgroundColor = $model->state_id == ReleaseSheetItem::STATE_RELEASED ? $this->getColor(1) : $this->getColor(0);
            $events[] = $event;
        }

        if ($id) {
            $this->updateItems($y);
            return $this->render('project', [
                'events' => $events,
                'y' => $y
            ]);
        }
        $this->updateItems($y);
        return $this->render('calendar', [
            'events' => $events,
            'y' => $y
        ]);
    }

    public function actionTask($y = null, $id = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }

        $events = [];

        $query = Task::find()->where([
            'in',
            'state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS
            ]
        ]);

        $query->andWhere([
            'like',
            'planned_end_date',
            $y
        ]);

        if ($id) {
            $query->andWhere([
                'project_id' => $id
            ]);
        }

        if ($query != null) {
            foreach ($query->each() as $model) {

                $event = new Event();
                $event->id = $model->id;
                $event->title = ' Task: ' . $model->title;
                $event->url = $model->url;
                $event->start = date('Y-m-d', strtotime($model->planned_end_date));
                $event->backgroundColor = "#FF9966";
                $event->borderColor = "#FF9966";
                $events[] = $event;
            }
        }

        $this->updateItems($y);
        return $this->render('project', [
            'events' => $events,
            'y' => $y
        ]);
    }

    public function actionMeeting($y = null, $id = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }

        $events = [];

        $query = Meeting::find()->where([
            'in',
            'state_id',
            [
                Meeting::STATE_SCHEDULED,
                Meeting::STATE_NEW
            ]
        ]);

        $query->andWhere([
            'like',
            'date',
            $y
        ]);

        if ($id) {
            $query->andWhere([
                'project_id' => $id
            ]);
        }

        if ($query != null) {
            foreach ($query->each() as $model) {

                $event = new Event();
                $event->id = $model->id;
                $event->title = ' Meeting: ' . $model->title;
                $event->url = $model->url;
                $event->start = date('Y-m-d', strtotime($model->date));
                $event->backgroundColor = "#FF9966";
                $event->borderColor = "#FF9966";
                $events[] = $event;
            }
        }

        $this->updateItems($y);
        return $this->render('project', [
            'events' => $events,
            'y' => $y
        ]);
    }

    public function actionInvoice($y = null, $id = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }

        $events = [];

        $query = Invoice::find()->where([
            'in',
            'state_id',
            [
                Invoice::STATE_DRAFT,
                Invoice::STATE_SUBMITTED
            ]
        ])->andWhere([
            'like',
            'invoiced_on',
            $y
        ]);
        if ($id) {
            $query->andWhere([
                'project_id' => $id
            ]);
        }
        foreach ($query->each() as $model) {
            $event = new Event();
            $event->id = $model->id;
            $event->title = 'Pending Invoice: ' . $model->project->title;
            $event->url = $model->url;
            $event->start = $model->invoiced_on;
            $event->backgroundColor = "#DC8C8C";
            $events[] = $event;
        }

        $this->updateItems($y);
        return $this->render('project', [
            'events' => $events,
            'y' => $y
        ]);
    }

    public function actionMilestone($y = null, $id = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }

        $events = [];

        $query = Milestone::find()->where([
            'in',
            'state_id',
            [
                Milestone::STATE_NSY,
                Milestone::STATE_ONGOING
            ]
        ])->andWhere([
            'like',
            'planned_end_date',
            $y
        ]);
        if ($id) {
            $query->andWhere([
                'project_id' => $id
            ]);
        }
        foreach ($query->each() as $model) {
            $event = new Event();
            $event->id = $model->id;
            $event->title = 'End: ' . $model;
            $event->url = $model->url;
            $event->start = $model->planned_end_date;
            $event->backgroundColor = "#FF952B";
            $events[] = $event;
        }

        foreach ($query->each() as $model) {
            $event = new Event();
            $event->id = $model->id;
            $event->title = 'Start: ' . $model;
            $event->url = $model->url;
            $event->start = $model->planned_start_date;
            $event->backgroundColor = "#6B8E23";
            $events[] = $event;
        }

        $this->updateItems($y);
        return $this->render('project', [
            'events' => $events,
            'y' => $y
        ]);
    }

    protected function updateItems($y = null)
    {
        $current = $y !== null ? strtotime($y . '-01') : time();

        $prev = date('Y-m', strtotime('-1 month', $current));
        $next = date('Y-m', strtotime('+1 month', $current));
        $this->menu['prev/'] = array(
            'label' => '<span class="glyphicon glyphicon-chevron-left"></span>',
            'title' => \Yii::t('app', $prev),
            'url' => Url::current([
                'y' => $prev
            ])
            // 'visible' => User::isAdmin ()
        );
        $this->menu['next/'] = array(
            'label' => '<span class="glyphicon glyphicon-chevron-right"></span>',
            'title' => \Yii::t('app', $next),
            'url' => Url::current([
                'y' => $next
            ])
            // 'visible' => User::isAdmin ()
        );
    }

    public function getColor($id)
    {
        $colors = array(
            "#33a2ff",
            "#00C957",
            "#808080",
            "#FF7F00"
        );

        $values = array_values($colors);
        return $values[$id % count($values)];
    }
}

