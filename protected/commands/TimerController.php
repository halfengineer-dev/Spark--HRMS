<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;
use app\models\UserStatus;
use app\models\User;
use app\modules\employee\models\Profile;

class TimerController extends TConsoleController
{

    /**
     * Send pending emails
     *
     * @return string
     */
    public function actionUserStatus()
    {
        self::log(__FUNCTION__ . ' Updating  User Status');
        $query = UserStatus::find()->where([
            'in',
            'state_id',
            [
                UserStatus::STATE_SUBMITTED
            ]
        ])->andWhere([
            '>',
            'date',
            date('Y-m-d', strtotime('-7 days'))
        ]);
        self::log('Status Found: ' . $query->count());
        foreach ($query->each() as $dayStatus) {
            self::log('Status: ' . $dayStatus->createdBy . " " . $dayStatus->date);
            if ($dayStatus->areAllProjectStatusApproved() && $dayStatus->work_time >= (8.5 * 3600)) {
                $dayStatus->state_id = UserStatus::STATE_APPROVED;
                if ($dayStatus->final_time > $dayStatus->getTotalTime(true)) {
                    $dayStatus->state_id = UserStatus::STATE_REJECTED;
                    $dayStatus->updateHistory('Daily Status total Time is greater than actual present time so rejected');
                }
                $dayStatus->save();
            }
        }

        return true;
    }

    public function actionAutoStatusAttendance()
    {
        self::log(__FUNCTION__ . ' adding  User Status');
        $query = User::findActive();
        foreach ($query->each() as $user) {
            self::log('User  Found: ' . $user);
            $lastUserStatus = $user->getUserStatuses()
                ->andWhere([
                'date' => date('Y-m-d', strtotime('-1 day'))
            ])
                ->one();
            if ($lastUserStatus == null) {
                $lastProjectsStatus = $user->getPmsProjectStatuses()
                    ->andWhere([
                    'date' => date('Y-m-d', strtotime('-1 day'))
                ])
                    ->all();

                foreach ($lastProjectsStatus->each() as $dayProjectStatus) {
                    self::log($dayProjectStatus->date . ' Status: ' . $dayProjectStatus->createdBy);
                }
            }
            if ($lastUserStatus == null) {
                if ($dayStatus->areAllProjectStatusApproved() && $dayStatus->work_time >= (8.5 * 3600)) {
                    $dayStatus->state_id = UserStatus::STATE_APPROVED;
                    if ($dayStatus->final_time > $dayStatus->getTotalTime(true)) {
                        $dayStatus->state_id = UserStatus::STATE_REJECTED;
                        $dayStatus->updateHistory('Daily Status total Time is greater than actual present time so rejected');
                    }
                    $dayStatus->save();
                }
            }
        }

        return true;
    }
}

