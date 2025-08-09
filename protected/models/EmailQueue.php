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
use app\modules\chat\models\Channel;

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
        $created_by_id = User::getCurrentUser();
        $model = isset($args['model']) ? $args['model'] : null;
        $title = (isset($args['subject'])) ? $args['subject'] : "EmailQueue";

        if ($model) {
            $to_user_id = $model->created_by_id;

            if ($model->hasAttribute('assign_to_id')) {
                $to_user_id = $model->assign_to_id;
            } elseif ($model->hasAttribute('manager_id')) {
                $to_user_id = $model->manager_id;
            } elseif (is_object($args['to'])) {
                $to_user_id = $args['to']->id;
            } else {
                $found1 = User::findOne([
                    'email' => $args['to']
                ]);
                if ($found1) {
                    $to_user_id = $found1->id;
                }
            }

            if ($to_user_id) {
                Notification::createIfNotDone([
                    'model' => $model,
                    'to_user_id' => $to_user_id,
                    'title' => $title,
                    'created_by_id' => $created_by_id
                ]);
            }
            $project_id = null;
            if ($model->hasAttribute('project_id')) {
                $project_id = $model->project_id;
            } elseif ($model instanceof \app\modules\pms\models\Project) {
                $project_id = $model->id;
            }
            if (! empty($project_id)) {
                // create channel message
                $user = User::findOne($to_user_id);
                if ($user && $user->isActive()) {
                    $title = "@" . $user . ' ' . $title;
                }
                Channel::createMessage($title, $created_by_id, $project_id);
            } else {
                Channel::createMessage($title, $created_by_id, $project_id, 'announcement');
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