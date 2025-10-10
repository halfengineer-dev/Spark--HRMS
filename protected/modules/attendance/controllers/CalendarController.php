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

use app\base\RandomColor;
use app\components\TController;
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\models\UserStatus;
use app\modules\attendance\models\Holiday;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\company\models\Company;
use app\modules\employee\models\Profile;
use Yii;
use yii2fullcalendar\models\Event;
use yii\helpers\Url;
use yii\web\HttpException;

/**
 * AccessCardController implements the CRUD actions for AccessCard model.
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
                            'attendance',
                            'lock-unlock-month',
                            'sync-user-month'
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
                            'user',
                            'download-pdf'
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
        $holidays = Holiday::findActive()->andWhere([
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
        $startDate = date('Y-m-01', strtotime($y));
        $endDate = date('Y-m-t', strtotime($y));

        $period = new \DatePeriod(new \DateTime($startDate), new \DateInterval('P1D'), (new \DateTime($endDate))->modify('+1 day'));

        foreach ($period as $date) {
            $dayOfWeek = $date->format('N'); // 6 = Saturday, 7 = Sunday
            if ($dayOfWeek == 6 || $dayOfWeek == 7) {
                $event = new Event();
                $event->id = 'weekend-' . $date->format('Ymd');
                $event->title = 'Weekly Off';
                $event->url = '#';
                $event->start = $date->format('Y-m-d');
                $event->backgroundColor = '#e55957';
                $event->borderColor = '#e55957';
                $events[] = $event;
            }
        }

        $this->updateItems($y);
        return $this->render('holiday_calendar', [
            'events' => $events,
            'y' => $y
        ]);
    }

    public function actionMy($y = null, $id = null)
    {
        $cid = null;
        if ($y == null) {
            $y = date('Y-m');
        }
        if ($id == null) {
            $id = \Yii::$app->user->id;
        }
        if (! User::hasAccess(5000, 'HR')) {
            // can see only their attendance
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
                $event->title = 'Actual Time:  ' . \Yii::$app->formatter->asHours($record->actual_time); // . ' [ IN- ' . $record->in_count . ' OUT- ' . $record->out_count . ' ]';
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
        $model = Profile::findOne($id);
        if ($model) {
            $cid = $model->company_id;
        }
        $this->updateItems($y, $id, $cid);
        return $this->render('my', [
            'events' => $events,
            'id' => $id,
            'y' => $y
        ]);
    }

    public function actionMyDepartment($y = null, $did = null)
    {
        $cid = null;
        if ($y == null) {
            $y = date('Y-m');
        }
        if ($did == null) {
            $did = \Yii::$app->user->identity->type_id;
        }

        $usersQuery = User::findActive()->alias('u')
            ->andWhere([
            'type_id' => $did
        ])
            ->select('id');

        $records = Record::find()->where([
            'in',
            'user_id',
            $usersQuery
        ]);

        $status = UserStatus::find()->where([
            'in',
            'user_id',
            $usersQuery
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
                continue;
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
                $event->title = 'Actual Time:  ' . \Yii::$app->formatter->asHours($record->actual_time); // . ' [ IN- ' . $record->in_count . ' OUT- ' . $record->out_count . ' ]';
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

        $this->updateItems($y, $id, $cid);
        return $this->render('myd', [
            'events' => $events,
            'y' => $y
        ]);
    }

    public function actionDownloadPdf($date, $id, $user_id)
    {
        $company = Company::findOne($id);
        $users = User::find()->alias('u')
            ->joinWith('profile as p')
            ->andWhere([
            // 'u.state_id' => User::STATE_ACTIVE,
            'p.company_id' => $id
        ])
            ->andWhere([
            'not in',
            'u.role_id',
            [
                '1'
            ]
        ])
            ->andWhere([
            'u.id' => $user_id
        ])
            ->orderBy('u.id ASC')
            ->one();
        if ($users) {
            $record = Record::find()->where([
                'AND',
                [
                    'user_id' => $user_id
                ],
                [
                    'like',
                    'day',
                    $date
                ]
            ]);
        } else {
            \Yii::$app->session->setFlash('danger', 'No data found for download!!!');
            return $this->redirect(\Yii::$app->request->referrer);
        }
        if (! $users->isAllowed()) {
            throw new HttpException(403, \Yii::t('app', 'You are not allowed to access this page.'));
        }
        $mpdf = new TPdfWriter();
        $mpdf->WriteHTML($this->renderPartial('record_export', [
            'date' => date('F Y', strtotime($date)),
            'users' => $users,
            'company' => $company,
            'record' => $record
        ]));
        $filename = 'Atendance Sheet' . date('Y-m-d') . '.pdf';
        $mpdf->Output($filename, 'D');
        exit();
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

        if (! User::hasAccess(1000, 'HR') && $id != \Yii::$app->user->id) {
            // can see only their attendance
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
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
                $event->title = 'Actual Time:  ' . \Yii::$app->formatter->asHours($record->actual_time) . ' [ IN- ' . $record->in_count . ' OUT- ' . $record->out_count . ' ]';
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
        $model = Profile::findOne($id);
        if ($model) {
            $cid = $model->company_id;
        }
        $this->updateItems($y, $id, $cid);
        return $this->render('my', [
            'events' => $events,
            'id' => $id,
            'y' => $y
        ]);
    }

    /**
     * Unlock for a month
     *
     * @param string $ym
     *            = 2022-05 default : date('Y-m')
     * @example php console attendance/record/unlock-month 2022-04
     */
    public function actionLockUnlockMonth($ym, $is_verified, $user)
    {
        if ($ym == null) {
            $ym = date('Y-m');
        }
        \Yii::$app->session->setFlash('info', 'Record ' . $is_verified);
        Record::lockUnlockMonth($ym, $is_verified, $user);
        return $this->redirect([
            'user',
            'id' => $user
        ]);
    }

    /**
     * TODO
     * Sync month attendance
     *
     * @param string $ym
     * @example php console attendance/record/sync-month user_id 2022-09
     */
    public function actionSyncUserMonth($user = null, $ym = null)
    {
        if ($user == null) {
            self::log("User missing :");
        }

        if ($ym == null) {
            $ym = date('Y-m');
        }
        $days = intval(date('t', strtotime($ym)));
        $active_user = User::findOne($user);
        \Yii::warning($active_user . ' :actionSyncUserMonth  :' . $ym);
        for ($i = 1; $i <= $days; $i ++) {
            $date = sprintf("%s-%02d", $ym, $i);
            \Yii::warning("Updating Attendence for date :" . $date);
            Record::syncUser($active_user, $date);
        }
        \Yii::warning("Updated Attendence for month :" . $ym);
        return $this->redirect([
            'user',
            'id' => $user
        ]);
    }

    protected function updateItems($y = null, $uid = null, $cid = null)
    {
        $current = $y !== null ? strtotime($y . '-01') : time();
        $prev = date('Y-m', strtotime('-1 month', $current));
        $next = date('Y-m', strtotime('+1 month', $current));

        $year_month = (\Yii::$app->request->get('y')) ? \Yii::$app->request->get('y') : date('Y-m');

        $this->menu['prev/'] = [
            'label' => '<span class="glyphicon glyphicon-chevron-left"></span>',
            'title' => \Yii::t('app', $prev),
            'url' => Url::current([
                'y' => $prev
            ])
            // 'visible' => User::isAdmin ()
        ];
        $this->menu['next/'] = [
            'label' => '<span class="glyphicon glyphicon-chevron-right"></span>',
            'title' => \Yii::t('app', $next),
            'url' => Url::current([
                'y' => $next
            ])
            // 'visible' => User::isAdmin ()
        ];
        if ($uid && Yii::$app->controller->action->id != 'holiday') {

            $this->menu['Auto Sync'] = [
                'label' => '<span class="glyphicon glyphicon-ok"></span> Auto Sync',
                'title' => Yii::t('app', 'Auto Sync'),
                'url' => [
                    'sync-user-month',
                    'user' => $uid,
                    'ym' => $year_month
                ],
                'visible' => User::hasAccess(5000, 'HR')
            ];

            $this->menu['lock'] = [
                'label' => Yii::t('app', 'Lock'),
                'title' => Yii::t('app', 'Lock'),
                'url' => [
                    'lock-unlock-month',
                    'ym' => $year_month,
                    'is_verified' => Record::IS_VERIFIED,
                    'user' => $uid
                ],
                'visible' => User::hasAccess(5000, 'HR')
            ];

            $this->menu['unlock'] = [
                'label' => Yii::t('app', 'UnLock'),
                'title' => Yii::t('app', 'UnLock'),
                'url' => [
                    'lock-unlock-month',
                    'ym' => $year_month,
                    'is_verified' => Record::IS_NOT_VERIFED,
                    'user' => $uid
                ],
                'visible' => User::hasAccess(5000, 'HR')
            ];
        }
        $this->menu['sheet'] = [
            'label' => '<span class="glyphicon glyphicon-download"></span>',
            'title' => \Yii::t('app', 'download'),
            'url' => Url::toRoute([
                'download-pdf',
                'id' => $cid,
                'date' => $y,
                'user_id' => $uid
            ]),
            'visible' => $cid != null
        ];
    }
}

?>