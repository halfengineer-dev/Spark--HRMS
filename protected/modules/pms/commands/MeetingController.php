<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\modules\pms\models\Meeting;

class MeetingController extends TConsoleController
{

    public function actionUpdate()
    {
        $query = Meeting::find()->where([
            'in',
            'state_id',
            [
                Meeting::STATE_SCHEDULED
            ]
        ]);
        foreach ($query->each() as $meeting) {
            self::log('Meetings: ' . $meeting);
            if ($meeting->date <= date('Y-m-d') && $meeting->state_id != Meeting::STATE_COMPLETED) {
                $meeting->state_id = Meeting::STATE_CANCELLED;
                $meeting->save();
            }
        }
        return true;
    }

    /**
     * Sends reminder for Project Meeting
     */
    public function actionReminder()
    {
        $query = Meeting::find()->where([
            'like',
            'date',
            date('Y-m-d H:i', strtotime("+10 minutes"))
        ])->andWhere([
            'state_id' => Meeting::STATE_SCHEDULED
        ]);
        self::log('Meetings found: ' . $query->count());
        foreach ($query->each() as $meeting) {
            self::log('Meeting type: ' . $meeting->type_id);
            if ($meeting->type_id == Meeting::TYPE_CLIENT_UPDATES) {
                $meeting->sendReminderToManager();
            } else {
                $meeting->sendReminderToTeam();
            }
            self::log('Reminders sent');
        }
    }
}