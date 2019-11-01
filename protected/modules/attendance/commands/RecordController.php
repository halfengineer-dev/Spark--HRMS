<?php
namespace app\modules\attendance\commands;

use app\models\EmailQueue;
use app\models\User;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\components\helpers\TEmailTemplateHelper;
use app\components\TConsoleController;

class RecordController extends TConsoleController
{

    public $date = null;

    public function options($actionID)
    {
        return [
            'date'
        ];
    }

    public function optionAliases()
    {
        return [
            'd' => 'date'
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
    public function actionSyncAttendence()
    {
        $hr = date('H');
        $min = date('i');
        if ($hr == '09' && $min == '30') {
            $date = $this->date != null ? $this->date : date('Y-m-d');

            Record::sync($date);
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
            $attendence = $user->getPrevAttendance($date);
            if ($attendence != null) {
                if (($attendence->state_id == Record::STATE_PRESENT) || $attendence->state_id == Record::STATE_EXTRA_PAYABLE) {
                    $time = strtotime($attendence->getInTimeOptions()) - strtotime($attendence->getOutTimeOptions());
                    $work_time = gmdate('H:i', $time);
                    if ($work_time < '09:30') {
                        $attends[] = $attendence;
                        $msg = $attendence->user . ", your working hours are less than 09:30 on " . $date;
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
            $attendence = $user->getPrevAttendance($date);
            if ($attendence != null) {
                if (($attendence->state_id == Record::STATE_PRESENT) || $attendence->state_id == Record::STATE_EXTRA_PAYABLE) {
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

