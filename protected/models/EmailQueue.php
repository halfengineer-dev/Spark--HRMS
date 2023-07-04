<?php

/**
 * Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * Author : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models;

use app\modules\pms\models\Client;
use app\modules\smtp\models\EmailQueue as SmtpEmailQueue;
use app\modules\employee\models\Profile;

/**
 *
 * @inheritdoc
 *
 */
class EmailQueue extends SmtpEmailQueue
{

    public static function add($args = [], $trySendNow = true)
    {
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