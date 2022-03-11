<?php

/**
 * Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * Author : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models;

use app\modules\pms\models\Client;
use app\modules\smtp\models\Account;

/**
 * This is the model class for table "tbl_email_queue".
 *
 * @property integer $id
 * @property string $from_email
 * @property string $to_email
 * @property string $message
 * @property string $subject
 * @property string $date_published
 * @property string $last_attempt
 * @property string $date_sent
 * @property integer $attempts
 * @property integer $state_id
 * @property integer $email_id
 * @property integer $project_id
 *
 */
class EmailQueue extends \app\components\TEmailQueue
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
     *            to_email
     */
    protected function unsubscribeCheck($to_email)
    {
        $found1 = User::findByEmail($to_email);
        $found2 = Department::findByEmail($to_email);
        $found3 = Client::findByEmail($to_email);
        if (($found1 && $found1->hasRank(10)) || $found2 || $found3) {
            return true;
        }
        if (! strstr($to_email, ENABLE_LDAP)) {
            return true;
        }
        $this->state_id = self::STATE_DELETED;
        self::log($to_email . ' Unsubscribed and so email Discarded');
        $this->updateAttributes([
            'state_id'
        ]);
        return false;
    }

    public function getMailer()
    {
        $emailAccount = Account::findByEmail($this->from_email);

        if (isset($emailAccount)) {
            if (\Yii::$app->mailer->account_id != $emailAccount->id) {
                return $emailAccount->getMailer();
            }
        }
        return \Yii::$app->mailer;
    }

    public function handleArgs($args = [])
    {
        if (isset($args['email_account_id'])) {
            $account = Account::findOne($args['email_account_id']);
        }
        if (isset($account)) {
            $this->email_account_id = $account->id;
        }
    }

    public static function clearSent($days = 90)
    {
        $query = self::find()->where([
            'in',
            'state_id',
            [
                EmailQueue::STATE_SENT,
                EmailQueue::STATE_DELETED
            ]
        ]);

        if (! empty($days)) {
            $query->andWhere([
                '<',
                'DATE(date_sent)',
                date('Y-m-d', strtotime('-' . $days . ' days'))
            ]);
        }

        self::deleteRelatedAll($query);
    }
}