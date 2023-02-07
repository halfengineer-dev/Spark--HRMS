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
        $found1 = User::findByEmail($to);
        $found2 = Department::findByEmail($to);
        $found3 = Client::findByEmail($to);
        $found4 = Profile::findByEmail($to);

        self::log("$found1 :$found2 :$found3 :$found4 ");

        if (in_array($to, [
            'support@jiwebtech.com'
        ])) {
            return parent::unsubscribeCheck($to);
        }
        // if not group or client then must be user
        if ($found2 == null && $found3 == null && $found4 == null) {

            if ($found1 == null || $found1->hasRank(0, 10)) {

                $this->discard();
                return false;
            }
        }

        return parent::unsubscribeCheck($to);
    }
}