<?php
namespace app\modules\attendance\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\models\UserStatus;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;

class RecordController extends TConsoleController
{

    public $date = null;

    public $force = false;

    public function options($actionID)
    {
        return [
            'date',
            'force'
        ];
    }

    public function optionAliases()
    {
        return [
            'd' => 'date',
            'f' => 'force'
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
    public function actionSync($user = null)
    {
        $date = $this->date != null ? $this->date : date('Y-m-d');

        self::log(__FUNCTION__ . ' command  :' . $date);
        // sync for yesterday as well
        $previousDay = date('Y-m-d', strtotime('-1 day ', strtotime($date)));
        Record::sync($previousDay);
        Record::sync($date);
    }

    public function actionSyncUser($user = null)
    {
        $date = $this->date != null ? $this->date : date('Y-m-d');

        $active_user = User::findOne($user);

        self::log($active_user . ' :actionSyncUser  :' . $date);

        Record::syncUser($active_user, $date);
    }

    /**
     * Timer Report send yesterday attendance to user and hr department
     */
    public function actionTimeReport()
    {
        self::log(__FUNCTION__ . 'Generating Attendance report');
        $date = date('Y-m-d', strtotime('-1 day'));

        $active_users = User::findActive()->andWhere([
            '!=',
            'role_id',
            User::ROLE_ADMIN
        ]);
        $attends = [];

        foreach ($active_users->each() as $user) {
            $attendence = Record::findOne([
                'day' => $date,
                // 'state_id' => Record::STATE_PRESENT,
                'user_id' => $user->id
            ]);
            if ($attendence != null) {
                $msg = '';
                if (($attendence->state_id == Record::STATE_PRESENT) || $attendence->state_id == Record::STATE_EXTRA_PAYABLE) {
                    $work_time = $attendence->total_time;
                    if ($work_time < 33480) {
                        $attends[$attendence->user_id] = $attendence;
                        $msg = $attendence->user . ", your working hours are less than 09:30 on " . $date;
                        // Announcements::addNew($msg, $user->id);
                    }
                }
                $to = $user->email;
                $sub = '[Attendance]' . "My Attendance Report - " . $date;
                $message = TEmailTemplateHelper::renderFile('@app/modules/attendance/template/attendence.php', [
                    'model' => $attendence,
                    'msg' => $msg
                ]);
                EmailQueue::add([
                    'to' => $to,
                    'subject' => $sub,
                    'html' => $message
                ], true);

                $userStatus = UserStatus::find()->where([
                    'date' => $date,
                    'created_by_id' => $user->id
                ])->count();
                if ($userStatus == 0) {
                    $status[$user->id] = $attendence;
                }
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

        if (! empty($status)) {
            $to = \Yii::$app->params['hr_email'];
            $message = TEmailTemplateHelper::renderFile('@app/modules/attendance/template/status-report.php', [
                'models' => $status,
                'date' => $date
            ]);
            $sub = '[Daily Status]' . "Report - " . $date;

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
        self::log(__FUNCTION__ . 'Generating Break report');
        $date = date("Y-m-d");
        $active_users = User::findActive();
        $attends = [];

        foreach ($active_users->each() as $user) {
            $attendence = $attendence = Record::findOne([
                'day' => $date,
                'user_id' => $user->id
            ]);
            if ($attendence != null) {
                if (($attendence->state_id == Record::STATE_PRESENT) || $attendence->state_id == Record::STATE_EXTRA_PAYABLE) {
                    $query = Event::find()->where([
                        'user_id' => $user->id,
                        'type_id' => Event::TYPE_OUT
                    ])
                        ->andWhere([
                        [
                            '>',
                            'created_on',
                            "14:30:00"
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

    public function actionSyncMonth($ym = '2020-01')
    {
        $today = date('Y-m-d');
        self::log("Attendence for month :" . $ym);

        for ($i = 24; $i <= 31; $i ++) {
            $date = sprintf("%s-%02d", $ym, $i);
            self::log("Updating Attendence for date :" . $date);
            if ($date == $today) {
                break;
            }
            Record::sync($date);
        }
        self::log("Updated Attendence for month :" . $ym);
    }

    public function actionUnlock()
    {
        $date = $this->date != null ? $this->date : date('Y-m-d', strtotime('-1 days'));

        self::log(__FUNCTION__ . 'Locking Attendance ' . $date);

        $records = Record::find()->where([
            'is_verified' => Record::IS_VERIFIED
        ])->andWhere([
            '=',
            'day',
            $date
        ]);

        foreach ($records->each() as $record) {
            self::log('Unlock Verify Attendance of user ' . $record->user_id . ' for date ' . $record->day);
            $record->is_verified = Record::IS_NOT_VERIFED;

            $record->updateAttributes([
                'is_verified'
            ]);
        }
    }

    public function actionUnlockMonth()
    {
        self::log(__FUNCTION__ . ' UnLocking Attendance');

        $records = Record::find()->where([
            'is_verified' => Record::IS_VERIFIED
        ])->andWhere([
            '>=',
            'day',
            date('Y-m-d', strtotime('-1 month'))
        ]);
        foreach ($records->each() as $record) {
            $query = $record->getEvents();
            $count = $query->count();
            $flag = false;
            foreach ($query->each() as $key => $event) {
                if ($key == 0) {
                    if ($event->type_id != Event::TYPE_IN) {
                        $flag = true;
                    }
                }
                if ($key == $count - 1) {
                    if ($event->type_id != Event::TYPE_OUT) {
                        $flag = true;
                    }
                }
                if ($count % 2 != 0) {
                    $flag = true;
                }
            }

            if ($flag == true || $count < 6) {
                self::log('Updating Record for user ' . $record->user . " for " . $record->day);
                $record->is_verified = Record::IS_NOT_VERIFED;
                $record->save();
            }
        }
    }

    /**
     * Auto verify attendance create three day ago
     *
     * @return string
     */
    public function actionVerify()
    {
        self::log(__FUNCTION__ . 'Locking Attendance');
        $date = date('Y-m-d', strtotime('-3 day'));

        $records = Record::find()->where([
            'is_verified' => Record::IS_NOT_VERIFED
        ])->andWhere([
            '<=',
            'day',
            $date
        ]);
        self::log('Getting Attendance of date ' . $date);
        $previousDate = date('l', strtotime('-1 day' . date('Y-m-d')));
        $weeklyOffs = [
            'Saturaday',
            'Sunday'
        ];
        if (! in_array($previousDate, $weeklyOffs)) {
            foreach ($records->each() as $record) {
                self::log('Verify Attendance of user ' . $record->user_id . ' for date ' . $record->day);
                $record->is_verified = Record::IS_VERIFIED;

                $record->updateAttributes([
                    'is_verified'
                ]);
            }
        }
    }

    /**
     * Auto Cancellation of Leave request after 1 for date of create if in pending state
     *
     * @return boolean
     */
    public function actionCancelLeave()
    {
        $date = date('Y-m-d', strtotime('-1 day'));

        $leaves = LeaveRequest::find()->where([
            'state_id' => LeaveRequest::STATE_PENDING
        ])->andWhere([
            '<=',
            'created_on',
            $date
        ]);
        self::log('Getting Leaves created before ' . $date);

        foreach ($leaves->each() as $leave) {
            $leave->state_id = LeaveRequest::STATE_REJECTED;
            $leave->save();
        }
    }

    /**
     * Remove duplicate
     */
    public function actionRemoveDuplicate()
    {
        self::log(__FUNCTION__ . 'Remove Duplicate Attendance');
        $date = date('Y-m-d', strtotime('-3 day'));

        $query = Record::find();

        $query->where([
            'is_verified' => Record::IS_NOT_VERIFED
        ])->andWhere([
            '>',
            'day',
            $date
        ]);

        $list = $query->all();

        foreach ($list as $record) {
            $record->deleteIfDuplicate();
        }
    }
}

