<?php

/**
 * Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * Author : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models;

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
        $mail = parent::add($args, false);

        return $mail;
    }

    public function sendNow()
    {
        if (parent::sendNow()) {
            if ($this->state_id == self::STATE_SENT) {
                // Delete emails alreday sent
                self::log('Deleting email already sent');
                return $this->delete();
            }
        }
        return false;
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
        if (($found1 && $found1->hasRank(10)) || $found2 || $found3) {
            return true;
        }
        if (! strstr($to, ENABLE_LDAP)) {
            return true;
        }
        $this->state_id = self::STATE_DELETED;
        self::log($to . ' Unsubscribed and so email Discarded');
        $this->updateAttributes([
            'state_id'
        ]);
        return false;
    }
}