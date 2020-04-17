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
                
                $model = new UserStatus();
                $model->loadDefaultValues();
                $model->date = date('Y-m-d');
                $model->extra_time = 0;
                $model->state_id = UserStatus::STATE_SUBMITTED;
                
                $model->work_done = "";
                $model->work_pending = "";
                $model->work_time = "00:00:00";
                
                $model->work_time += $model->todayTaskTime();
                $model->work_time += $model->todayTicketTime();
                $model->work_time += $model->todayPermissionTime();
                
                $model->save();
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

