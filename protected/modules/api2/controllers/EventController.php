<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\api2\controllers;

use app\models\Log;
use app\modules\api2\components\ApiTxController;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Machine;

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

    public function actionEvent($cid, $tid, $gid)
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
        if (empty($card)){
            $response['error'] = 'Not Allowed, AccessCard is not active';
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
        
        $gate = Machine::find()->where([
            'id' => $gid,
            'state_id' => Machine::STATE_ACTIVE
        ])->one();
        if (empty($gate)){
            $response['error'] = 'Not Allowed, Gate is not active or Invalid.';
            $response['status'] = '400';
            return $response;
        }
        $model->machine_event_id = $gid;
        
        
        if ($card && $card->state_id == AccessCard::STATE_ACTIVE) {
            $model->state_id = Event::STATE_ALLOWED;
            $response['status'] = '200';
            $response['card'] = $card->toArray();
            
            $user=$card->user;
            if(!empty($user))
            {
                $response['card']['user']=$user->toArray();
            }
        } else {
            $model->state_id = Event::STATE_NOT_ALLOWED;
            $response['error'] = 'This operation is not allowed';
            $response['status'] = '400';
        }
        
        $query = Event::find()->where([
            'user_id' => $model->user_id,
            'type_id'=> $model->type_id,
        ])->andWhere([
            '>=',
            'created_on',
            date("Y-m-d H:i:s", strtotime("-60 seconds"))
        ]);
        $prev = $query->one();
        if (!empty($prev)){
            $response['prev'] = $prev;
        }else{
            $model->time = date('H:i:s');
            $model->date = date("Y-m-d");
            $model->save();
        }
        return $response;
    }
   
}
