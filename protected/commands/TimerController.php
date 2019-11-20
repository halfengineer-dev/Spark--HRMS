<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;
use app\modules\pms\models\ProjectStatus;
use Yii;
use app\models\UserStatus;

class TimerController extends TConsoleController
{

    const MAX_ATTEMPTS = 5;

    /**
     * Send pending emails
     *
     * @return string
     */
    public function actionUserStatus()
    {
        $query = UserStatus::find()->where([
            'not',
            'state_id',
            UserStatus::STATE_APPROVED
        ])->andWhere([
            '>',
            'date',
            date('Y-m-d', strtotime('-7 days'))
        ]);

        foreach ($query->each() as $dayStatus) {
            if ($dayStatus->areAllProjectStatusApproved()) {
                $dayStatus->state_id = UserStatus::STATE_APPROVED;
                $dayStatus->save();
            }
        }

        return true;
    }

/**
 * create backup of database
 *
 * @return string
 */
}

