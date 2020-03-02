<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\api2\controllers;

use app\modules\api2\components\ApiTxController;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Machine;
use app\models\User;
use app\modules\attendance\models\Record;

/**
 * UserController implements the API actions for User model.
 */
class EventController extends ApiTxController
{

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator']['except'] = [
            'event'
        ];
        $behaviors['authenticator']['optional'] = [];

        return $behaviors;
    }

    protected function verbs()
    {
        $verbs = parent::verbs();
        $verbs['get'] = [
            'GET'
        ];
        return $verbs;
    }

    public function actionEvent($cid, $tid = null)
    {
        \Yii::$app->response->format = 'json';
        $response = [
            'controller' => $this->id,
            'action' => $this->action->id,
            'status' => '400',
            'count' => 0
        ];
        $card = AccessCard::find()->where([
            'card_id' => $cid,
            'state_id' => AccessCard::STATE_ACTIVE
        ])->one();
        if (empty($card) || ! $card->user->isActive()) {
            $response['msg'] = 'Your Access Card is Not Active. Please contact HR department';
            if (! empty($card)) {
                $response['msg'] = 'Your user account is banned. Please contact HR department';
                if ($card->user->state_id == User::STATE_INACTIVE) {
                    $response['msg'] = 'Your user account is inactive. Please contact HR department';
                }
            }
            $response['status'] = '400';
            return $response;
        }
        $model = new Event();
        $model->user_id = $card->user_id;
        $model->created_by_id = $card->user_id;
        if ($tid == Event::TYPE_IN) {
            $model->type_id = Event::TYPE_IN;
        } else {
            $model->type_id = Event::TYPE_OUT;
        }

        $gate = Machine::findActive()->andWhere([
            'ip_address' => \yii::$app->request->remoteIP
        ])->one();

        if (empty($gate)) {
            $response['msg'] = 'Not Allowed, Gate is not active or Invalid.';
            $response['status'] = '400';
            return $response;
        }
        $model->machine_event_id = $gate->id;

        if ($card && $card->state_id == AccessCard::STATE_ACTIVE) {
            $model->state_id = Event::STATE_ALLOWED;
            $response['status'] = 200;
            $response['card'] = $card->asJson();

            if (! empty($card->user)) {
                $response['card']['user'] = $card->user->asJson();
                $response['card']['department'] = $card->user->department->asJson();
                $response['card']['machine'] = $gate;
            }
        } else {
            $model->state_id = Event::STATE_NOT_ALLOWED;
            $response['error'] = 'This operation is not allowed';
            $response['status'] = '400';
        }

        $query = Event::find()->where([
            'user_id' => $model->user_id,
            'type_id' => $model->type_id
        ])->andWhere([
            '>=',
            'created_on',
            date("Y-m-d H:i:s", strtotime("-60 seconds"))
        ]);
        $prev = $query->one();
        $response['msg'] = 'Welcome';
        if (! empty($prev)) {
            $response['prev'] = $prev;
        } else {
            $model->time = date('H:i:s');
            $model->date = date("Y-m-d");
            $firstPunch = Event::find()->where([
                'user_id' => $model->user_id,
                'date' => date("Y-m-d")
            ])->one();

            if (! $model->save()) {
                $response['error'] = 'This operation is not allowed';
                $response['status'] = '400';
            }
            if (empty($firstPunch)) {
                $today = date('Y-m-d') . " " . '09:30';
                $lateDuration = strtotime(date('Y-m-d H:i')) - strtotime($today);
                if ($lateDuration > 0) {
                    $late = \Yii::$app->formatter->asDuration($lateDuration);
                    $response['msg'] = 'You are ' . $late . " late";
                }

                $response['record'] = Record::updateAttendance($model);
            }
            $response['event'] = $model;
        }
        return $response;
    }
}
