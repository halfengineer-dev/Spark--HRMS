<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\commands;

use app\components\TConsoleController;
use app\models\User;
use app\models\UserStatus;
use app\modules\attendance\models\search\Record;
use app\models\Department;
use app\modules\asset\models\Log;
use app\modules\asset\models\Device;

class StatusController extends TConsoleController
{

    /**
     * Reject User status
     *
     * @return boolean
     */
    public function actionReject()
    {
        self::log(__FUNCTION__ . ' Updating  User Status');
        $query = UserStatus::find()->where([
            'in',
            'state_id',
            [
                UserStatus::STATE_SUBMITTED
            ]
        ])->andWhere([
            '<',
            'date',
            date('Y-m-d', strtotime('-7 days'))
        ]);
        self::log('Status Found: ' . $query->count());
        foreach ($query->each() as $dayStatus) {

            $msg = ' Auto rejected based on working hours';
            $dayStatus->state_id = UserStatus::STATE_REJECTED;
            self::log('Status: ' . $dayStatus->createdBy . " " . $dayStatus->date . ' ' . $msg);
            $dayStatus->updateHistory($msg);

            if (! $dayStatus->save()) {
                $errors = $dayStatus->getErrors();

                if (! empty($errors['work_pending'])) {
                    $dayStatus->work_pending = $msg . time();
                }
                if (! empty($errors['work_done'])) {
                    $dayStatus->work_done = $msg . time();
                }
                $dayStatus->save();
            }
            // Record::statusAttendance($dayStatus);
        }

        return true;
    }

    /**
     * Send pending emails
     *
     * @return string
     */
    public function actionUserStatus($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-7 days'));
        }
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
            $date
        ]);
        self::log('Status Found: ' . $query->count());
        foreach ($query->each() as $dayStatus) {
            self::log('Checking ==>' . $dayStatus);
            if (! $dayStatus->areAllProjectStatusApproved()) {
                self::log('Project Status not approved');
                continue;
            }
            if ($dayStatus->work_time < (8.5 * 3600)) {
                self::log($dayStatus->work_time . ': is less than 8:30 hours=' . (8.5 * 3600));
                continue;
            }
            $msg = ' Auto approved/rejected based on working hours. ';
            $dayStatus->state_id = UserStatus::STATE_APPROVED;

            if ($dayStatus->type_id == UserStatus::TYPE_WFH) {
                // DO Nothing
                $msg .= '. Work from home';
            }

            $present_time = $dayStatus->getTotalTime(true);
            if ($dayStatus->type_id == UserStatus::TYPE_WFO && $dayStatus->final_time > $present_time) {
                $dayStatus->state_id = UserStatus::STATE_REJECTED;
                $msg .= $dayStatus->final_time . '=>Daily Status total Time is greater than actual present time : ' . $present_time . ' so rejected';
            }
            self::log($msg);
            $dayStatus->updateHistory($msg);

            $dayStatus->save();
        }

        return true;
    }

    /**
     * Send pending emails
     *
     * @return string
     */
    public function actionReview($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-30 days'));
        }
        self::log(__FUNCTION__ . ' Updating  User Status');
        $query = UserStatus::find()->where([
            'in',
            'state_id',
            [
                UserStatus::STATE_SUBMITTED,
                UserStatus::STATE_APPROVED
            ]
        ])->andWhere([
            '>',
            'date',
            $date
        ]);
        self::logQuery($query);
        self::log('Status Found: ' . $query->count());
        foreach ($query->each() as $dayStatus) {
            self::log('Checking ==>' . $dayStatus);

            $dayStatus->reviewAndFixWorkDone();
        }

        return true;
    }

    /**
     * automatically set attendance based on user status status.
     * php console.php status/auto-status-attendance 2020-04-17
     *
     * @param string $date
     *            // Y-m-d
     * @return boolean
     */
    public function actionAutoStatusAttendance($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 day'));
        }

        $query = User::findActive();
        $query->andWhere([
            '!=',
            'role_id',
            User::ROLE_ADMIN
        ]);

        self::log($date . ' : adding  User Status for ' . $query->count());

        foreach ($query->each() as $user) {
            $lastUserStatus = $user->getUserStatuses()
                ->andWhere([
                'date' => $date
            ])
                ->one();
            $attendance = $user->getAttendanceRecord($date);
            if ($lastUserStatus == null && Record::isWorking($date) && $attendance->state_id != Record::STATE_ABSENT) {

                $model = new UserStatus();
                $model->loadDefaultValues();
                $model->date = $date;
                $model->created_by_id = $user->id;

                $model->extra_time = 0;
                $model->state_id = UserStatus::STATE_SUBMITTED;

                $model->work_done = $date . " NONE";
                $model->work_pending = $date . " NONE";
                $model->work_time = 0;

                $model->work_time += $model->todayTaskTime();
                $model->work_time += $model->todayTicketTime();
                $model->work_time += $model->todayPermissionTime();

                if ($model->save()) {
                    $lastUserStatus = $model;
                    self::log('new User Status : ' . $model);
                }
            }
            if ($lastUserStatus == null) {
                self::log('NO  User Status : ' . $user);
                continue;
            }
            if ($lastUserStatus->state_id != UserStatus::STATE_APPROVED) {
                self::log($lastUserStatus . ' User Status work_time: ' . $lastUserStatus->getWorkTime());
                if ($lastUserStatus->areAllProjectStatusApproved() && $lastUserStatus->work_time >= (8.5 * 3600)) {
                    $lastUserStatus->state_id = UserStatus::STATE_APPROVED;

                    $lastUserStatus->save();
                }
            }

            Record::statusAttendance($lastUserStatus);
        }

        return 1;
    }

    /*
     * One time: Depart move to active users in department
     */
    public function actionDepartment()
    {
        $query = Department::find()->alias('d')->joinWith('manager as m');

        $query->where([
            'NOT IN',
            'm.state_id',
            [
                User::STATE_ACTIVE
            ]
        ]);

        self::log('Departments     : ' . $query->count());

        foreach ($query->each() as $department) {
            $old = $department->manager;
            foreach ($department->getUsers()->each() as $user) {
                if ($user->isActive() && $user->hasRank(1000)) {
                    $department->manager_id = $user->id;
                    break;
                }
            }
            if (! $department->manager->isActive()) {
                $department->manager_id = 3;
            }
            if ($old->id != $department->manager_id) {
                $department->save();
            }
            self::log($department . ' old :' . $old . '  :new manager : ' . $department->manager);
        }
    }
}

