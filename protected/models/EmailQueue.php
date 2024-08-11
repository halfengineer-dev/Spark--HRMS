<?php

/**
 * Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * Author : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models;

use app\modules\employee\models\Profile;
use app\modules\notification\models\Notification;
use app\modules\pms\models\Client;
use app\modules\smtp\models\EmailQueue as SmtpEmailQueue;

/**
 *
 * @inheritdoc
 *
 */
class EmailQueue extends SmtpEmailQueue
{

    public static function add($args = [], $trySendNow = true)
    {
        self::log('emailqueue add ');
        $model = isset($args['model']) ? $args['model'] : null;
        $title = (isset($args['subject'])) ? $args['subject'] : "EmailQueue";

        if ($model && $model->hasAttribute('assign_to_id')) {
            $isNotify = Notification::isNotify([
                'model' => $model,
                'to_user_id' => $model->assign_to_id,
                'title' => $title,
                'created_by_id' => $model->created_by_id
            ]);
            if (! $isNotify) {
                Notification::create([
                    'model' => $model,
                    'to_user_id' => $model->assign_to_id,
                    'title' => $title,
                    'created_by_id' => $model->created_by_id
                ]);
            }
        }

        // dont send emails
        return parent::add($args, false);
    }

    /**
     *
     * @param
     *            to
     */
    protected function unsubscribeCheck($to)
    {
        if (in_array($to, [
            'support@jiwebtech.com'
        ])) {
            return true;
        }

        $found1 = User::findOne([
            'email' => $to
        ]);
        if ($found1) {
            if (! $found1->isActive() || $found1->hasRank(0, 10)) {

                $this->discard();
                return false;
            }
            return true;
        }
        $found2 = Department::findByEmail($to);
        if ($found2) {
            if (! $found2->isActive()) {

                $this->discard();
                return false;
            }
            return true;
        }

        $found3 = Client::findByEmail($to);
        if ($found3) {
            if (! $found3->isActive()) {

                $this->discard();
                return false;
            }
            return true;
        }
        $found4 = Profile::findByEmail($to);
        if ($found4) {
            return true;
        }

        self::log("none matching so check next ");

        return parent::unsubscribeCheck($to);
    }
}