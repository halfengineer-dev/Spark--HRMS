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
namespace app\modules\attendance\commands;

use app\components\TConsoleController;
use app\components\helpers\TArrayHelper;
use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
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
        return TArrayHelper::merge(parent::options($actionID), [
            'date',
            'force',
            'extra'
        ]);
    }

    public function optionAliases()
    {
        return TArrayHelper::merge(parent::optionAliases(), [
            'd' => 'date',
            'f' => 'force',
            'e' => 'extra'
        ]);
    }

    /**
     * Sync attendance for a date
     *
     * @param
     *            -d
     * @example php console.php attendance/record/sync -d=2019-06-26
     *         
     * @return mixed
     */
    public function actionSync($days = 1)
    {
        $date = $this->date != null ? $this->date : date('Y-m-d');

        self::log(__FUNCTION__ . ' command  :' . $date . '==> days:' . $days);

        // sync for yesterday as well
        while ($days >= 0) {
            $previousDay = date('Y-m-d', strtotime("-$days days ", strtotime($date)));
            Record::sync($previousDay);
            $days --;
        }
    }

    /**
     * Sync attendance for a date
     *
     * @param
     *            -d
     * @example php console.php attendance/record/sync -d=2019-06-26
     *         
     * @return mixed
     */
    public function actionSyncWeek()
    {
        $dayName = date('l');

        self::log(__FUNCTION__ . ' dayname  :' . $dayName);

        if ($dayName == 'Sunday' || $this->force) {
            $this->actionSync(7);
        }
    }

    /**
     * Sync from last
     */
    public function actionSyncFromLast()
    {
        $date = $this->date != null ? $this->date : date('Y-m-d');

        self::log(__FUNCTION__ . ' command  :' . $date);
        // sync for yesterday as well
        Record::syncFromLast($date);
    }

    /**
     * Sync Single user attendance for date
     * specifiy date as -d=2022-05-05
     *
     * @param integer $user
     *            id
     * @example php console.php attendance/record/sync-user 3 -d=2019-06-26
     */
    public function actionSyncUser($user = null)
    {
        $date = $this->date != null ? $this->date : date('Y-m-d');

        $active_user = User::findOne($user);

        self::log($active_user . ' :actionSyncUser  :' . $date);

        Record::syncUser($active_user, $date);
    }

    public static function isValidDate($date)
    {
        $dateTime = strtotime($date);
        if (date('Y-m-d', $dateTime) === $date) {
            if (time() > $dateTime) {
                return true;
            }
        }
        return false;
    }

    /**
     * Sync month attendance
     *
     * @param string $ym
     * @example php console attendance/record/sync-user-month user_id 2022-09
     */
    public function actionSyncUserMonth($user = null, $ym = null)
    {
        if ($user == null) {
            self::log("User missing :");
        }

        if ($ym == null) {
            $ym = date('Y-m');
        }
        $active_user = User::findOne($user);

        self::log($active_user . ' :actionSyncUserMonth  :' . $ym);

        for ($i = 1; $i <= 31; $i ++) {
            $date = sprintf("%s-%02d", $ym, $i);

            if (! self::isValidDate($date)) {
                continue;
            }
            self::log("Updating Attendence for date :" . $date);

            Record::syncUser($active_user, $date);
        }
        self::log("Updated Attendence for month :" . $ym);
    }

    /**
     * Timer Report send yesterday attendance to user and hr department
     */
    public function actionTimeReport()
    {
        $to = Department::findByTitle('HR')->email;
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
    public function actionBreakReport($date = null)
    {
        if ($date == null) {
            $date = date("Y-m-d");
        }

        self::log(__FUNCTION__ . 'Generating Break report for : ' . $date);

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
                        'user_id' => $user->id
                    ])
                        ->andWhere([
                        'between',
                        'TIME(created_on)',
                        date("13:00:00"),
                        date("14:30:00")
                    ])
                        ->orderBy('created_on DESC');
                    $events = $query->one();
                    if ($events != null && $events->type_id == Event::TYPE_OUT) {
                        $attends[] = $events;
                    }
                }
            }
        }

        if (! empty($attends)) {
            $to = Department::findByTitle('HR')->email;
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

    /**
     * Sync month attendance
     *
     * @param string $ym
     * @example php console attendance/record/sync-month 2022-04
     */
    public function actionSyncMonth($ym = null)
    {
        if ($ym == null) {
            $ym = date('Y-m');
        }
        self::log("Attendence for month :" . $ym . ' and  force:' . $this->force);

        for ($i = 1; $i <= 31; $i ++) {
            $date = sprintf("%s-%02d", $ym, $i);
            self::log("Updating Attendence for date :" . $date);
            if (! self::isValidDate($date)) {
                continue;
            }
            Record::sync($date, $this->force);
        }
        self::log("Updated Attendence for month :" . $ym);
    }

    /**
     * Unlock Attendence for a date -d=2022-05-05
     *
     * @example php console attendance/record/unlock -d=2022-04-04
     */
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

    /**
     * Unlock for a month
     *
     * @param string $ym
     *            = 2022-05 default : date('Y-m')
     * @example php console attendance/record/unlock-month 2022-04
     */
    public function actionUnlockMonth($ym = null, $user = null)
    {
        if ($ym == null) {
            $ym = date('Y-m');
        }

        self::log($user . ' UnLocking month Attendance' . $ym);
        Record::lockUnlockMonth($ym, Record::IS_NOT_VERIFED, $user);
    }

    /**
     * Lock month attendance
     *
     * @param string $ym
     *            = 2020-06, default : date('Y-m')
     * @example php console attendance/record/lock-month 2022-04
     */
    public function actionLockMonth($ym = null)
    {
        if ($ym == null) {
            $ym = date('Y-m');
        }
        self::log(__FUNCTION__ . ' Locking month Attendance' . $ym);
        Record::lockUnlockMonth($ym, Record::IS_VERIFIED);
    }

    /**
     * Auto verify attendance create three day ago
     *
     * @return string
     */
    public function actionVerify()
    {
        self::log(__FUNCTION__ . 'Locking Attendance');
        $date = date('Y-m-d', strtotime('-7 day'));

        $records = Record::find()->where([
            'is_verified' => Record::IS_NOT_VERIFED
        ])->andWhere([
            '<=',
            'day',
            $date
        ]);

        self::log('Getting Attendance since date ' . $date);

        foreach ($records->each() as $record) {
            self::log('Verify Attendance of user ' . $record->user_id . ' for date ' . $record->day);
            $record->is_verified = Record::IS_VERIFIED;

            $record->updateAttributes([
                'is_verified'
            ]);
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
            $leave->updateHistory('AI rejected');
            $leave->save();
        }
    }

    /**
     * Remove duplicate
     */
    public function actionRemoveDuplicate($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-3 day'));
        } else {
            $date = date('Y-m-d', strtotime($date));
        }

        self::log(__FUNCTION__ . 'Remove Duplicate Attendance starting: ' . $date);

        $query = Record::find();

        $query->where([
            'is_verified' => Record::IS_NOT_VERIFED
        ])->andWhere([
            '>',
            'day',
            $date
        ]);

        foreach ($query->each() as $record) {
            $record->deleteIfDuplicate();
        }
    }

    /**
     * Clear old events
     *
     * @param number $m
     */
    public function actionClearEvents($m = 3)
    {
        $query = Event::find()->andWhere([
            '<',
            'created_on',
            date('Y-m-d H:i:s', strtotime("-$m months"))
        ])
            ->orderBy('id asc')
            ->limit(1000);

        // Event::logQuery($query);
        Event::log("Cleaning up Events : " . $query->count());
        foreach ($query->each() as $event) {
            Event::log("Deleting  Event :" . $event->id . ' - ' . $event);
            try {
                $event->delete();
            } catch (\Exception $e) {
                echo $e->getMessage();
                echo $e->getTraceAsString();
            }
        }
        if ($m == 0) {
            Event::truncate();
        }
    }
}

