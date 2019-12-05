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
        self::log( __FUNCTION__. ' Updating  User Status');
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
            self::log('Status: ' . $dayStatus->createdBy);
            if ($dayStatus->areAllProjectStatusApproved() && $dayStatus->work_time >= (8.5 * 3600)) {
                $dayStatus->state_id = UserStatus::STATE_APPROVED;
                $dayStatus->save();
            }
        }

        return true;
    }
}

