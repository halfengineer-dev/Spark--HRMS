<?php

/**
 * Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * Author : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models;

use app\modules\emailreader\models\OutgoingServer;
use Yii;
use app\modules\pms\models\Client;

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
        $mailer = Yii::$app->cache->get($this->from_email);
        if ($mailer) {
            return $mailer;
        }

        $mailer = \Yii::$app->mailer;

        if (isset($this->email_account_id)) {
            $emailAccount = OutgoingServer::findActive()->cache(10)
                ->andWhere([
                'id' => $this->email_account_id
            ])
                ->one();
        } else {
            $emailAccount = OutgoingServer::findByEmail($this->from_email);
        }
        if (isset($emailAccount)) {

            $mailer = $emailAccount->getMailer();
            Yii::$app->cache->set($this->from_email, $mailer);
        }
        return $mailer;
    }

    public function handleArgs($args = [])
    {
        if (isset($args['email_account_id'])) {
            $account = OutgoingServer::findOne($args['email_account_id']);
        } else {
            $to_email = isset($args['from']) ? self::cleanEmailAddress($args['from']) : null;
            $account = OutgoingServer::findByEmail($to_email);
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