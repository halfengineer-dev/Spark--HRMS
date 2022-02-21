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

/**
 * UserController implements the API actions for User model.
 */
class EventController extends ApiTxController
{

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
            'ip_address' => \yii::$app->request->userIP
        ])->one();

        if (empty($gate)) {

            if (YII_ENV == 'prod') {
                $response['msg'] = 'Not Allowed, Gate is not active or Invalid.';
                $response['status'] = '400';
                return $response;
            } else {
                // testing perpose only
                $gate = Machine::findActive()->one();
            }
        }
        $model->machine_event_id = $gate->id;
        $roaster = $model->user->profile->getCurrentRoaster();
        $is_night_shift = $roaster->working_in_night_shift;
        $firstPunch = Event::find()->where([
            'user_id' => $model->user_id,
            'date' => date("Y-m-d")
        ])->one();
        if ($is_night_shift) {
            $record = Record::find()->where([
                'user_id' => $model->user_id,
                'day' => date("Y-m-d")
            ])->one();
            if ($record) {
                $firstPunch = $record->getEvents()->one();
            }
        }
        if (empty($firstPunch)) {
            // doesn't check first punch case for night shift employees
            if ($roaster->working_in_night_shift == false) {

                $start = date('Y-m-d') . " " . $roaster->start_time;
                $early_punch = time() - strtotime($start);

                if ($early_punch < 0) {
                    $response['msg'] = 'Not Allowed, You are ' . \Yii::$app->formatter->asDuration(- ($early_punch)) . " early!";
                    $response['status'] = '400';
                    return $response;
                }
            }
        }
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

        $query = $model->lastEvent(); // last 1 minute

        $prev = $query->one();
        $response['msg'] = 'Welcome';
        if (! empty($prev)) {
            $response['prev'] = $prev;
        } else {
            $model->time = date('H:i:s');
            $model->date = date("Y-m-d");

            // if event is IN and have longer break
            if ($model->type_id == Event::TYPE_IN) {
                $event = Event::find()->where([
                    'user_id' => $model->user_id,
                    'date' => date('Y-m-d')
                ]);
                $event->andWhere([
                    'type_id' => Event::TYPE_OUT
                ])
                    ->andWhere([
                    '>=',
                    'created_on',
                    date("Y-m-d H:i:s", strtotime('-45 minutes'))
                ])
                    ->andWhere([
                    '!=',
                    'machine_event_id',
                    3
                ]);
                if (! empty($firstPunch) && $event->count() == 0) {
                    $response['msg'] = 'You have exceeded your break time';
                }
            }
            if (! $model->save()) {
                $response['error'] = 'This operation is not allowed';
                $response['status'] = '400';
            }
            $firstPunch = Event::find()->where([
                'user_id' => $model->user_id,
                'date' => date("Y-m-d")
            ])->one();
            if (empty($firstPunch)) {
                $today = date('Y-m-d') . " " . '08:30';
                $lateDuration = time() - strtotime($today);
                if ($lateDuration > 0) {
                    $late = \Yii::$app->formatter->asDuration($lateDuration);
                    $response['msg'] = 'You are ' . $late . " late";
                }
            }

            $response['record'] = Record::updateAttendance($model);
            if (\Yii::$app->hasModule('meal')) {
                $out = Consumer::handleEvent($model);
                if (! empty($out)) {
                    $response['msg'] = '';
                } else if ($model->type_id == Event::TYPE_OUT) {
                    $response['msg'] = 'Thank You';
                }
            }

            // if event is OUT and time is after 6:30 p.m and user is not an external user
            $user_rank = $card->user->role->rank_id;
            $project_status = true;
            $user_status = true;
            if ($is_night_shift) {
                if ($model->type_id == Event::TYPE_OUT && strtotime($model->time) >= strtotime("03:00:00") && strtotime($model->time) < strtotime("08:00:00") && ($user_rank != 1)) {
                    $project_status = $card->user->getPmsProjectStatuses()
                        ->andWhere([
                        'date' => date('Y-m-d', strtotime('-1 day'))
                    ])
                        ->one();
                    $user_status = $card->user->getUserStatuses()
                        ->andWhere([
                        'date' => date('Y-m-d', strtotime('-1 day'))
                    ])
                        ->one();
                }
            } else {
                if ($model->type_id == Event::TYPE_OUT && strtotime($model->time) >= strtotime("18:30:00") && ($user_rank != 1)) {
                    // check today's project and user-status
                    $project_status = $card->user->getPmsProjectStatuses()
                        ->andWhere([
                        'date' => date('Y-m-d')
                    ])
                        ->one();
                    $user_status = $card->user->getUserStatuses()
                        ->andWhere([
                        'date' => date('Y-m-d')
                    ])
                        ->one();
                }
            }
            if (is_null($project_status) && is_null($user_status)) {
                $response['msg'] = 'You have not submitted your Project and User Status';
            } elseif (is_null($project_status)) {
                $response['msg'] = 'You have not submitted your Project status';
            } elseif (is_null($user_status)) {
                $response['msg'] = 'You have not submitted your User status';
            }
            $response['event'] = $model;
        }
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
            $response['cafeteria_mode'] = ($gate->id == 3 && $record && $record->state_id != MealRecord::STATE_COMPLETED) ? true : false;
            $response['url'] = \Yii::$app->urlManager->createAbsoluteUrl([
                '/meal/default/machine',
                'id' => ($record) ? $record->id : null
            ]);
            $response['status'] = '200';
        } else {
            $response['msg'] = 'Gate is temporarily closed.';
            $response['status'] = '400';
        }
        return $response;
    }
}