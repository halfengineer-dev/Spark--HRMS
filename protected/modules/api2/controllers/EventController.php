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

use app\models\User;
use app\modules\api2\components\ApiTxController;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Machine;
use app\modules\attendance\models\Record;
use app\modules\meal\models\Record as MealRecord;
use app\modules\meal\models\search\Consumer;
use yii\caching\TagDependency;
use yii\helpers\Url;

/**
 * UserController implements the API actions for User model.
 */
class EventController extends ApiTxController
{

    /**
     *
     * {@inheritdoc}
     */
    public function afterAction($action, $result)
    {
        $server = 'mosquitto';
        $port = 1883;
        $clientId = 'test-publisher2';

        $mqtt = new \PhpMqtt\Client\MqttClient($server, $port, $clientId);

        try {
            $mqtt->connect();
            $mqtt->publish('promis/attendance/event', 'Update', 0);
            $mqtt->disconnect();
        } catch (\Exception $e) {}

        return parent::afterAction($action, $result);
    }

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator']['except'] = [
            'event',
            'gate-data'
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
            'status' => '403',
            'count' => 0
        ];
        $card = AccessCard::find()->cacheTagged('AccessCard')
            ->where([
            'card_id' => $cid,
            'state_id' => AccessCard::STATE_ACTIVE
        ])
            ->one();

        if (empty($card)) {
            AccessCard::log($cid . ' :  Not found in records');
            $response['msg'] = 'Your Access Card is Not Active. Please contact HR department';
            $response['status'] = 403;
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
        $gate = Machine::findActive()->cache()
            ->andWhere([
            'ip_address' => \yii::$app->request->userIP
        ])
            ->one();

        if (empty($gate)) {

            if (YII_ENV == 'prod') {
                $response['msg'] = 'Not Allowed, Gate is not active or Invalid.';
                $response['status'] = 403;
                return $response;
            } else {
                // testing perpose only
                $gate = Machine::findActive()->one();
            }
        }
        $model->machine_event_id = $gate->id;
        if (! $card->user->isActive()) {
            $model->state_id = Event::STATE_NOT_ALLOWED;
            $response['msg'] = 'Your Access Card is Not Active. Please contact HR department';
            if (! empty($card)) {
                $response['msg'] = 'Your user account is banned. Please contact HR department';
                if ($card->user->state_id == User::STATE_INACTIVE) {
                    $response['msg'] = 'Your user account is inactive. Please contact HR department';
                }
            }
            $response['status'] = 403;
            AccessCard::log($card->user . ' :  Error : ' . $response['msg']);
        } elseif ($card->state_id == AccessCard::STATE_ACTIVE) {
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
            $response['status'] = 403;
        }

        $query = $model->lastEvent(); // last 1 minute

        $prev = $query->one();
        if (! empty($prev)) {
            $response['prev'] = $prev;
            return $response;
        }
        $model->time = date('H:i:s');
        $model->date = date("Y-m-d");
        if (! $model->save()) {
            $response['msg'] = 'Event not saved';
            $response['status'] = 400;
        }
        if ($model->state_id == Event::STATE_NOT_ALLOWED) {
            return $response;
        }
        $response['msg'] = 'Welcome !!!';
        $response['record'] = Record::updateAttendance($model);
        if (\Yii::$app->hasModule('meal')) {
            $out = Consumer::handleEvent($model);
            if (! empty($out)) {
                $response['msg'] = '';
            } else if ($model->type_id == Event::TYPE_OUT) {
                $response['msg'] = 'Thank You';
            }
        }

        $response['event'] = $model;

        return $response;
    }

    /**
     * Provide gate machine status along with cafeteria mode
     *
     * @return string[]|boolean[]|NULL[]
     */
    public function actionGateData()
    {
        \Yii::$app->response->format = 'json';
        $response = [
            'controller' => $this->id,
            'action' => $this->action->id,
            'status' => '400'
        ];
        $gate = Machine::findActive()->andWhere([
            'ip_address' => \yii::$app->request->userIP
        ])->one();

        $record = MealRecord::find()->where([
            'day' => date('Y-m-d')
        ])->one();
        if ($gate) {
            $response['data'] = $gate->asJson();
            $response['cafeteria_mode'] = ($gate->type_id == Machine::TYPE_CAFETERIA && $record && $record->state_id != MealRecord::STATE_COMPLETED) ? true : false;
            $response['url'] = Url::toRoute([
                '/meal/default/machine',
                'id' => ($record) ? $record->id : null
            ], true);
            $response['status'] = '200';
        } else {
            $response['msg'] = 'Gate is temporarily closed.';
            $response['status'] = '400';
        }
        return $response;
    }
}