<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\api\controllers;

use app\models\Interview;
use app\models\Project;
use app\modules\emailreader\models\Email;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\helpers\ArrayHelper;

/**
 * UserController implements the API actions for User model.
 */
class UserController extends ApiTxController
{

    public function behaviors()
    {
        return ArrayHelper::merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class
                ],
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'check',
                            'get',
                            'update',
                            'delete',
                            'view',
                            'add',
                            'logout',
                            'change-password',
                            'logout',
                            'add-log'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ],
                    [
                        'actions' => [
                            
                            'login',
                            'signup',
                            'recover',
                            'check',
                            'mode',
                            'beat',
                            'get',
                            'instagram',
                            'add-log',
                            'notifications'
                        ],
                        'allow' => true,
                        'roles' => [
                            '?',
                            '*',
                            '@'
                        ]
                    ]
                ]
            ]
        ]);
    }

    public function actionNotifications()
    {
        return $this->sendResponse([
            'status' => self::API_OK,
            'Projects' => Project::find()->count(),
            'emails' => Email::find()->count(),
            'interviews' => Interview::find()->count(),
        ]);
    }
}
