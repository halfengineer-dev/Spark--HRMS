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

namespace app\modules\api\controllers;

use app\models\User;
use app\modules\api\components\ApiBaseController;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Machine;
use app\modules\attendance\models\Record;
use app\modules\meal\models\Record as MealRecord;
use app\modules\meal\models\search\Consumer;
use yii\helpers\Url;

/**
 * UserController implements the API actions for User model.
 */

/**
 *
 * @OA\Info(
 *   version="1.0",
 *   title="Application API",
 *   description="implements the API actions for Event model.",
 *   @OA\Contact(
 *     name="Shiv Charan Panjeta",
 *     email="shiv@toxsl.com",
 *   ),
 * ),
 * @OA\SecurityScheme(
 *      securityScheme="bearerAuth",
 *      in="header",
 *      name="bearerAuth",
 *      type="http",
 *      scheme="bearer",
 * )
 *
 */
class EventController extends ApiBaseController
{

    public $modelClass = "app\modules\attendance\models\Event";

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['index']);
        // unset($actions['create']);
        // unset($actions['update']);
        // unset($actions['delete']);
        return $actions;
    }

    /**
     *
     * @OA\Get(
     *     path="/api/event/event",
     *     @OA\Parameter(
     *          name="cid",
     *          in="query",
     *          required=true,
     *          description="The card ID specific to this event",
     *          example="3432423",
     *          @OA\Schema(
     *              type="string"
     *          ),
     *     ),
     *     @OA\Parameter(
     *          name="tid",
     *          in="query",
     *          required=false,
     *          description="The type ID specific to this event IN/OUT",
     *          example=true,
     *          @OA\Schema(
     *              type="boolean"
     *          ),
     *     ),
     *     @OA\Response(response="200", description="event saved")
     * )
     */
    public function actionEvent($cid, $tid = null)
    {
        \Yii::$app->response->format = 'json';
        $response = [
            'controller' => $this->id,
            'action' => $this->action->id,
            'status' => '403',
            'count' => 0
        ];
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
            $gate->notifyGate($response['msg']);
            return $response;
        }
        $model = new Event();
        $model->user_id = $card->user_id;
        $model->created_by_id = $card->user_id;
        $model->machine_event_id = $gate->id;

        if ($tid == Event::TYPE_IN) {
            $model->type_id = Event::TYPE_IN;
        } else {
            $model->type_id = Event::TYPE_OUT;
        }
        if ($gate->isCafeteria()) {
            $model->type_id = Event::TYPE_EXTRA;
        }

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
            $gate->notifyGate($response['msg']);
            return $response;
        }
        $response['msg'] = 'Welcome !!!';
        if ($model->type_id == Event::TYPE_OUT) {
            $response['msg'] = 'Thank You';
        }
        $response['url'] = Url::to([
            '/attendance/machine/display-all'
        ], true);
        $response['record'] = Record::updateAttendance($model);
        if ($gate->isCafeteria() && \Yii::$app->hasModule('meal')) {
            $out = Consumer::handleEvent($model);
            if (! empty($out)) {
                $response['msg'] = '';
            } else if ($model->type_id == Event::TYPE_EXTRA) {
                $response['msg'] = 'Lunch Allowed';
            }
        }

        $response['event'] = $model;
        $gate->notifyGate($response);
        return $response;
    }

    /**
     * Provide gate machine status along with cafeteria mode
     *
     * @return string[]|boolean[]|NULL[]
     */
    /**
     *
     * @OA\Get(
     *     path="/api/event/gate-data",
     *     @OA\Response(response="200", description="get gate information")
     * )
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

    /**
     * @OA\Post(
     *     path="/api/event/hook",
     *     description="Webhook action to record entry/exit events and update attendance records",
     *     @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"emp_code"},
     *              @OA\Property(property="emp_code", type="string", example="EMP-001"),
     *              @OA\Property(property="type_id", type="integer", example=0, description="0 for IN, 1 for OUT, 2 for Lunch"),
     *              @OA\Property(property="created_on", type="string", example="2026-07-24 10:00:00", description="Optional timestamp")
     *          )
     *     ),
     *     @OA\Response(response="200", description="Event saved and attendance record updated")
     * )
     */
    public function actionHook()
    {
        \Yii::$app->response->format = 'json';
        $response = [
            'controller' => $this->id,
            'action' => $this->action->id,
            'status' => '400',
            'msg' => 'Bad Request'
        ];

        $request = \Yii::$app->request;
        $empCode = $request->post('emp_code');
        $createdOn = $request->post('created_on');
        $tid = $request->post('type_id');
        if (empty($empCode)) {
            $body = $request->bodyParams;
            $empCode = isset($body['emp_code']) ? $body['emp_code'] : null;
            $tid = isset($body['type_id']) ? $body['type_id'] : null;
            $createdOn = isset($body['created_on']) ? $body['created_on'] : null;
        }

        if (empty($empCode)) {
            $response['msg'] = 'emp_code parameter is required.';
            return $response;
        }

        $empCode = trim($empCode);

        $user = User::find()->alias('u')
            ->joinWith('profile as p')
            ->where([
                'p.id' => $empCode,
                'u.state_id' => User::STATE_ACTIVE
            ])
            ->one();

        if (empty($user)) {
            $response['msg'] = 'User not found or is inactive.';
            $response['status'] = '404';
            return $response;
        }

        $date = date('Y-m-d');
        $time = date('H:i:s');

        $model = new Event();
        $model->user_id = $user->id;
        $model->created_by_id = $user->id;
        $model->machine_event_id = 0;
        $model->state_id = Event::STATE_ALLOWED;
        $model->created_on = $createdOn;
        $model->date = date('Y-m-d', strtotime($createdOn));
        $model->time = date('H:i:s', strtotime($createdOn));

        if ($tid !== null && in_array((int)$tid, [Event::TYPE_IN, Event::TYPE_OUT, Event::TYPE_EXTRA])) {
            $model->type_id = (int)$tid;
        } else {
            $model->type_id = Event::TYPE_IN;
        }
        if (!$model->save()) {
            $response['msg'] = 'Event not saved';
            $response['errors'] = $model->getErrors();
            $response['status'] = '400';
            return $response;
        }

        $response['msg'] = 'Welcome !!!';
        if ($model->type_id == Event::TYPE_OUT) {
            $response['msg'] = 'Thank You';
        }

        $response['record'] = Record::updateAttendance($model);
        $response['event'] = $model;
        $response['status'] = '200';

        return $response;
    }
}
