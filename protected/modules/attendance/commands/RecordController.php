<?php
namespace app\modules\attendance\commands;

use app\models\EmailQueue;
use app\models\User;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use yii\base\Exception;
use yii\console\Controller;
use app\components\helpers\TEmailTemplateHelper;
use yii\helpers\VarDumper;

class RecordController extends Controller
{

    public $attendanceDate = null;

    public function options($actionID)
    {
        return [
            'attendanceDate'
        ];
    }

    public function optionAliases()
    {
        return [
            'd' => 'attendanceDate'
        ];
    }

    /**
     * Sync attendance using date: php console.php attendance/record/sync-attendence -d=2019-06-26
     *
     * @param
     *            -d
     * @example php console.php attendance/record/sync-attendence -d=2019-06-26
     *         
     * @return mixed
     */
    public function actionSyncAttendence($date = null)
    {
        $hr = date('H');
        $min = date('i');
        if ($hr == '09' && $min == '30') 
        {
            $date = $this->attendanceDate;

            $data = [];
            $presentUser = [];
            $activeUsers = [];
            User::log("Updating user Attandance ");
            try {

                $date = $date != null ? $date : date('Y-m-d');

                // update previous day attendance
                $previousDate = date('Y-m-d', strtotime('-1 day', strtotime($date)));
                if (date('l', strtotime($previousDate)) != "Sunday") {
                    $active_users = User::findActive()->andWhere([
                        '!=',
                        'role_id',
                        User::ROLE_ADMIN
                    ]);

                    if (! empty($active_users)) {
                        foreach ($active_users->each() as $active_user) {
                            $attendance = $active_user->getPrevAttendance($previousDate);
                            if ($attendance != null) {
                                if (($attendance->state_id == Record::STATE_PRESENT) || $attendance->state_id == Record::STATE_EXTRA_PAYABLE) {
                                    $attendance->in_time = $attendance->getInTimeOptions($previousDate);
                                    $attendance->out_time = $attendance->getOutTimeOptions($previousDate);
                                    $attendance->total_working_hours = $attendance->getTotalWorkHours();
                                    $attendance->save();
                                }
                            }
                        }
                    }
                }

                $attendance_events = Event::find()->where([
                    'date' => $date
                ])->all();

                if (count($attendance_events) > 0) {
                    foreach ($attendance_events as $attendance_event) {
                        $user = AccessCard::find()->where([
                            'user_id' => $attendance_event->user_id,
                            'state_id' => AccessCard::STATE_ACTIVE
                        ])->one();

                        if ($user) {
                            $model = Event::find()->where([
                                'date' => $attendance_event->date,
                                'user_id' => $user->user_id
                            ])->one();

                            if ($model != null) {
                                $attend = Record::find()->where([
                                    'user_id' => $model->user_id,
                                    'day' => $date
                                ])->one();
                            }

                            if ($attend == null) {
                                $attendence = new Record();
                                $attendence->user_id = $model->user_id;
                                $attendence->type_id = Record::TYPE_AUTO;
                                $dayname = date('l', strtotime($date));
                                $attendence->state_id = ($dayname != "Saturday") ? Record::STATE_PRESENT : Record::STATE_EXTRA_PAYABLE;

                                $attendence->day = $date;
                                $attendence->in_time = date("g:i a", strtotime($model->time));
                                $attendence->out_time = "0";
                                $attendence->total_working_hours = "0";
                                $attendence->created_by_id = $model->user_id;
                                if ($attendence->save()) {
                                    $data[] = $attendence;
                                }
                            }
                            $presentUser[] = $model->user_id;
                        }
                    }
                }

                $dayname = date('l', strtotime($date));
                if ($dayname != "Saturday" && $dayname != "Sunday") {
                    $active_users = User::findActive()->andWhere([
                        '!=',
                        'role_id',
                        User::ROLE_ADMIN
                    ]);

                    if (! empty($active_users)) {
                        foreach ($active_users->each() as $active_user) {

                            $result = LeaveRequest::find()->where([
                                'created_by_id' => $active_user->id,
                                'state_id' => LeaveRequest::STATE_APPROVED
                            ])->andWhere([
                              'like',
                              'start_date',
                               date('Y-m-d')
                            ])                            
                            ->one();
                            if($result){
                                $onLeave = new Record();
                                $onLeave->user_id = $active_user->id;
                                $onLeave->type_id = Record::TYPE_AUTO;
                                $onLeave->state_id = ($result->is_halfday) ? Record::STATE_HALFDAY : Record::STATE_LEAVE;
                                $onLeave->created_by_id =$active_user->id;
                                $onLeave->day = $date;
                                $onLeave->total_working_hours = "0";
                                $onLeave->save();
                            }
                            if ($result == null) {
                                $activeUsers[] = $active_user->id;
                            }
                        }
                    }

                    $leftUsers = array_diff($activeUsers, $presentUser);
                    foreach ($leftUsers as $leftUser) {
                        $is_absent = Record::find()->where([
                            'user_id' => $leftUser,
                            'day' => $date
                        ])->one();
                        if ($is_absent == null) {
                            $attendence = new Record();
                            $attendence->user_id = $leftUser;
                            $attendence->type_id = Record::TYPE_AUTO;
                            $dayname = date('l', strtotime($date));
                            $attendence->state_id = Record::STATE_ABSENT;
                            $attendence->created_by_id = $leftUser;
                            $attendence->day = $date;
                            $attendence->total_working_hours = "0";
                            $attendence->save();
                        }
                    }
                }

                if (! empty($data)) {
                    foreach ($data as $attend_model) {
                        $attend_model->total_working_hours = $attend_model->getTotalWorkHours();
                        $attend_model->save();
                    }
                }
            } catch (Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
    }

    /**
     * Timer Report send yesterday attendance to user and hr department
     */
    public function actionTimeReport()
    {
        $date = date("Y-m-d", strtotime("-1 day"));
        $active_users = User::findActive()->andWhere([
            '!=',
            'role_id',
            User::ROLE_ADMIN
        ]);
        $attends = [];

        foreach ($active_users->each() as $user) {
            $attendance = $user->getPrevAttendance($date);
            if ($attendance != null) {
                if (($attendance->state_id == Record::STATE_PRESENT) || $attendance->state_id == Record::STATE_EXTRA_PAYABLE) {
                    $time = strtotime($attendance->getInTimeOptions()) - strtotime($attendance->getOutTimeOptions());
                    $work_time = gmdate('H:i', $time);
                    if ($work_time < '09:30') {
                        $attends[] = $attendance;
                        $msg = $attendance->user . ", your working hours are less than 09:30 on " . $date;
                        // Announcements::addNew($msg, $user->id);
                    }
                }
            }
            $events = $user->getPrevEvents($date);

            if ($events != null) {
                $to = $user->email;
                $sub = '[Attendance]' . "My Attendance Report - " . $date;
                $message = TEmailTemplateHelper::renderFile('@app/modules/attendance/template/attendence.php', [
                    'model' => $user,
                    'events' => $events,
                    'date' => $date
                ]);
                EmailQueue::add([
                    'to' => $to,
                    'subject' => $sub,
                    'html' => $message
                ], true);
            }
        }

        if (! empty($attends)) {
            $to = \Yii::$app->params['hr_email'];
            $message = TEmailTemplateHelper::renderFile('@app/modules/attendance/template/attendence-report.php', [
                'models' => $attends,
                'date' => $date
            ]);
            $sub = '[Attendance]' . "Attendance Report - " . $date;

            EmailQueue::add([
                'to' => $to,
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }

    /**
     * Send today's lunch report to hr department
     */
    public function actionBreakReport()
    {
        $date = date("Y-m-d");
        $active_users = User::findActive();
        $attends = [];

        foreach ($active_users->each() as $user) {
            $attendance = $user->getPrevAttendance($date);
            if ($attendance != null) {
                if (($attendance->state_id == Record::STATE_PRESENT) || $attendance->state_id == Record::STATE_EXTRA_PAYABLE) {
                    $query = Event::find()->where([
                        'user_id' => $user->id,
                        'type_id' => Event::TYPE_OUT
                    ])
                        ->andWhere([
                        'and',
                        [
                            'date' => $date
                        ],
                        [
                            '<=',
                            'time',
                            "15:30:00"
                        ]
                    ])
                        ->orderBy('time DESC');

                    $events = $query->one();
                    if ($events != null) {
                        $attends[] = $events;
                    }
                }
            }
        }

        if (! empty($attends)) {
            $to = \Yii::$app->params['hr_email'];
            $sub = '[Attendance]' . "Attendance Report - " . $date;
            $message = TEmailTemplateHelper::renderFile('@app/modules/attendance/template/break-report.php', [
                'events' => $attends,
                'date' => $date
            ]);
            EmailQueue::add([
                'to' => $to,
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }
}

