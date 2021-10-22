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
namespace app\modules\attendance\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use yii2fullcalendar\models\Event;
use yii\helpers\Url;
use app\modules\attendance\models\Holiday;
use app\base\RandomColor;
use app\models\UserStatus;
use app\modules\attendance\models\Event as AttendanceEvent;

/**
 * AccessCardController implements the CRUD actions for AccessCard model.
 */
class CalendarController extends TController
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
                            'index',
                            'attendance'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'my',
                            'holiday',
                            'user'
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
     * Lists all birtday Calendar models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $events = [
            [
                'label' => 'Attendance',
                'url' => Url::toRoute([
                    '/attendance/calendar/attendance'
                ])
            ],
            [
                'label' => 'Holidays',
                'url' => Url::toRoute([
                    '/attendance/calendar/holiday'
                ])
            ]
        ];
        return $this->render('index', [
            'items' => $events
        ]);
    }

    /**
     * Lists all Attendance and leave record.
     *
     * @return mixed
     */
    public function actionAttendance($y = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        $records = Record::find()->alias('r')
            ->joinWith('user as u')
            ->where([
            'in',
            'r.state_id',
            [
                Record::STATE_ABSENT,
                Record::STATE_LEAVE
            ]
        ])
            ->andWhere([
            'not in',
            'u.state_id',
            [
                User::STATE_BANNED
            ]
        ])
            ->andWhere([
            'like',
            'DATE(day)',
            $y
        ]);

        $events = [];
        foreach ($records->each() as $record) {
            $event = new Event();
            $event->id = $record->id;
            $event->title = $record->user->full_name . '[' . $record->user->department . ']';
            $event->url = $record->url;
            $event->start = $record->day;
            $event->backgroundColor = ($record->state_id == Record::STATE_ABSENT) ? '#e55957' : '#1fae66';
            $events[] = $event;
        }

        $lastmonth = date('Y-m' . '-01', strtotime('-1 month'));
        $leaves = LeaveRequest::find()->where([
            '>=',
            'DATE(created_on)',
            $lastmonth
        ]);

        foreach ($leaves->each() as $leave) {
            $leavedays = explode(',', $leave->start_date);
            foreach ($leavedays as $leaveday) {
                $color = '';
                $state = '';
                if ($leave->state_id == LeaveRequest::STATE_APPROVED) {
                    $state = 'Approved';
                    $color = '#1fae66';
                } elseif ($leave->state_id == LeaveRequest::STATE_REJECTED) {
                    $state = 'Rejected';
                    $color = '#e55957';
                } elseif ($leave->state_id == LeaveRequest::STATE_CANCELLED) {
                    $state = "Cancelled";
                    $color = '#ccc';
                }

                $records = Record::find()->where([
                    'day' => $leaveday,
                    'user_id' => $leave->created_by_id
                ])->one();
                if ($records) {
                    // skip if already part of attendance
                    continue;
                }

                $event = new Event();
                $event->id = $leave->id;
                $event->title = $leave->createdBy->full_name . '[ Leave ' . $state . ']';
                $event->url = $leave->url;
                $event->start = $leaveday;
                $event->backgroundColor = $color;
                $events[] = $event;
            }
        }
        $this->updateItems($y);
        return $this->render('_calendar', [
            'events' => $events,
            'y' => $y
        ]);
    }

    public function actionHoliday($y = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        $holidays = Holiday::findActive()->where([
            'is_working' => Holiday::IS_NOT_WORKING
        ]);
        $events = [];
        foreach ($holidays->each() as $model) {
            $event = new Event();
            $event->id = $model->id;
            $event->title = $model->title;
            $event->url = $model->url;
            $event->start = date('Y-m-d', strtotime($model->day));
            $event->backgroundColor = RandomColor::fromText($model);
            $events[] = $event;
        }
        $this->updateItems($y);
        return $this->render('holiday_calendar', [
            'events' => $events,
            'y' => $y
        ]);
    }

    public function actionMy($y = null, $id = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        if ($id == null) {
            $id = \Yii::$app->user->id;
        }

        $records = Record::find()->where([
            'user_id' => $id
        ]);

        $status = UserStatus::find()->where([
            'created_by_id' => $id
        ]);

        $events = [];

        foreach ($records->each() as $record) {
            if ($record->state_id == Record::STATE_ABSENT) {
                $color = '#e55957';
            } elseif ($record->state_id == Record::STATE_OFFICIAL_OFF || $record->state_id == Record::STATE_WEEKLY_OFF) {
                $color = '#0033ee';
            } elseif ($record->state_id == Record::STATE_LEAVE || $record->state_id == Record::STATE_HALFDAY || $record->state_id == Record::STATE_UNAPPROVED_HD || $record->state_id == Record::STATE_EPSL) {
                $color = '#f0ad4e';
            } elseif ($record->state_id == Record::STATE_PRESENT || $record->state_id == Record::STATE_SHORTLEAVE || $record->state_id == Record::STATE_EXTRA_PAYABLE || $record->state_id == Record::STATE_EPH) {
                $color = '#1fae66';
            } else {
                $color = '#e55957';
            }
            // For attendance record
            $event = new Event();
            $event->id = $record->id;
            $event->title = $record->user->full_name . '.' . '[' . $record->user->department . ']' . '.' . '[' . $record->getState() . ']' . (($record->is_verified) ? ' [Locked]' : ' [Unlocked]');
            $event->url = $record->url;
            $event->start = $record->day;
            $event->backgroundColor = $color;
            $events[] = $event;

            // For Working hours and timings
            if (! is_null($record->in_time)) {
                $event = new Event();
                $event->id = $record->id;
                $event->title = 'Timing :  ' . \Yii::$app->formatter->asTime($record->in_time) . ' - ' . \Yii::$app->formatter->asTime($record->out_time) . ' [' . \Yii::$app->formatter->asHours($record->total_time) . ']';
                $event->url = $record->url;
                $event->start = $record->day;
                $event->backgroundColor = $color;
                $events[] = $event;
                
                // For Actual time
                $event = new Event();
                $event->id = $record->id;
                $event->title = 'Actual Time:  ' . \Yii::$app->formatter->asHours($record->actual_time) . ' [ IN- ' . $record->getRecordEvents(AttendanceEvent::TYPE_IN)->count() . ' OUT- ' . $record->getRecordEvents(AttendanceEvent::TYPE_OUT)->count() . ' ]';
                $event->url = $record->url;
                $event->start = $record->day;
                $event->backgroundColor = $color;
                $events[] = $event;
            }
        }

        foreach ($status->each() as $user_status) {
            if ($user_status->state_id == UserStatus::STATE_REJECTED) {
                $color = '#e55957';
            } elseif ($user_status->state_id == UserStatus::STATE_SUBMITTED) {
                $color = '#f0ad4e';
            } elseif ($user_status->state_id == UserStatus::STATE_APPROVED) {
                $color = '#1fae66';
            }
            // For User-status
            $status_event = new Event();
            $status_event->id = $user_status->id;
            $status_event->title = 'User Status: ' . $user_status->getState();
            $status_event->url = $user_status->url;
            $status_event->start = $user_status->date;
            $status_event->backgroundColor = $color;
            $events[] = $status_event;
        }

        $this->updateItems($y);
        return $this->render('my', [
            'events' => $events,
            'y' => $y
        ]);
    }

    /**
     * Renders the calendar of user
     *
     * @param integer $id
     * @return string
     */
    public function actionUser($y = null, $id = null)
    {
        if ($y == null) {
            $y = date('Y-m');
        }
        if ($id == null) {
            $id = \Yii::$app->user->id;
        }

        $records = Record::find()->where([
            'user_id' => $id
        ]);

        $status = UserStatus::find()->where([
            'created_by_id' => $id
        ]);

        $events = [];

        foreach ($records->each() as $record) {
            if ($record->state_id == Record::STATE_ABSENT) {
                $color = '#e55957';
            } elseif ($record->state_id == Record::STATE_OFFICIAL_OFF || $record->state_id == Record::STATE_WEEKLY_OFF) {
                $color = '#0033ee';
            } elseif ($record->state_id == Record::STATE_LEAVE || $record->state_id == Record::STATE_HALFDAY || $record->state_id == Record::STATE_UNAPPROVED_HD || $record->state_id == Record::STATE_EPSL) {
                $color = '#f0ad4e';
            } elseif ($record->state_id == Record::STATE_PRESENT || $record->state_id == Record::STATE_SHORTLEAVE || $record->state_id == Record::STATE_EXTRA_PAYABLE || $record->state_id == Record::STATE_EPH) {
                $color = '#1fae66';
            } else {
                $color = '#e55957';
            }
            // For Attendance record
            $event = new Event();
            $event->id = $record->id;
            $event->title = $record->user->full_name . '.' . '[' . $record->user->department . ']' . '.' . '[' . $record->getState() . ']' . (($record->is_verified) ? ' [Locked]' : ' [Unlocked]');
            $event->url = $record->url;
            $event->start = $record->day;
            $event->backgroundColor = $color;
            $events[] = $event;

            // For working hours and timings
            if (! is_null($record->in_time)) {
                $event = new Event();
                $event->id = $record->id;
                $event->title = 'Timing :  ' . \Yii::$app->formatter->asTime($record->in_time) . ' - ' . \Yii::$app->formatter->asTime($record->out_time) . ' [' . \Yii::$app->formatter->asHours($record->total_time) . ']';
                $event->url = $record->url;
                $event->start = $record->day;
                $event->backgroundColor = $color;
                $events[] = $event;

                // For Actual time
                $event = new Event();
                $event->id = $record->id;
                $event->title = 'Actual Time:  ' . \Yii::$app->formatter->asHours($record->actual_time) . ' [ IN- ' . $record->getRecordEvents(AttendanceEvent::TYPE_IN)->count() . ' OUT- ' . $record->getRecordEvents(AttendanceEvent::TYPE_OUT)->count() . ' ]';
                $event->url = $record->url;
                $event->start = $record->day;
                $event->backgroundColor = $color;
                $events[] = $event;
            }
        }
        foreach ($status->each() as $user_status) {
            if ($user_status->state_id == UserStatus::STATE_REJECTED) {
                $color = '#e55957';
            } elseif ($user_status->state_id == UserStatus::STATE_SUBMITTED) {
                $color = '#f0ad4e';
            } elseif ($user_status->state_id == UserStatus::STATE_APPROVED) {
                $color = '#1fae66';
            }
            // For User-status
            $status_event = new Event();
            $status_event->id = $user_status->id;
            $status_event->title = 'User Status: ' . $user_status->getState();
            $status_event->url = $user_status->url;
            $status_event->start = $user_status->date;
            $status_event->backgroundColor = $color;
            $events[] = $status_event;
        }

        $this->updateItems($y);
        return $this->render('my', [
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
}

?>