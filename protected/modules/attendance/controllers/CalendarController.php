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
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use yii2fullcalendar\models\Event;
use yii\helpers\Url;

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
    public function actionAttendance()
    {
        $records = Record::find()->where([
            'in',
            'state_id',
            [
                Record::STATE_ABSENT,
                Record::STATE_LEAVE
            ]
        ]);
        $events = [];
        $cur_year = date('Y');
        foreach ($records->each() as $record) {
            $event = new Event();
            $event->id = $record->id;
            $event->title = $record->user->full_name . '[' . $record->user->department . ']';
            $event->url = $record->url;
            $event->start = date($cur_year . '-m-d', strtotime($record->day));
            $event->backgroundColor = ($record->state_id == Record::STATE_ABSENT) ? '#e55957' : '#1fae66';
            $events[] = $event;
        }

        $lastmonth = date('Y-m', strtotime('-1 month'));
        $leaves = LeaveRequest::find()->where([
            '>=',
            'created_on',
            $lastmonth
        ])->andWhere([
            'in',
            'state_id',
            [
                LeaveRequest::STATE_APPROVED,
                LeaveRequest::STATE_REJECTED
            ]
        ]);

        foreach ($leaves->each() as $leave) {
            $leavedays = explode(',', $leave);
            foreach ($leavedays as $leaveday) {
                $state = '';
                if ($leave->state_id == LeaveRequest::STATE_APPROVED) {
                    $state = 'Approved';
                } else {
                    $state = 'Rejected';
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
                $event->backgroundColor = ($leave->state_id == LeaveRequest::STATE_APPROVED) ? '#1fae66' : '#e55957';
                $events[] = $event;
            }
        }

        return $this->render('_calendar', [
            'events' => $events
        ]);
    }
}

?>