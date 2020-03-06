<?php
namespace app\modules\pms\commands;

use app\components\TConsoleController;
use app\modules\pms\models\Meeting;

class MeetingController extends TConsoleController
{

    public function actionUpdateMeetings()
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
}