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

use app\components\TController;
use app\components\filters\AccessRule;
use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Response;

/**
 * Default controller for the `Api` module
 */
class DefaultController extends TController
{

    /**
     * Renders the index view for the module
     *
     * @return string
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class
                ],
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'json'
                        ],
                        'allow' => true,

                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ]
                ]
            ]
        ];
    }

    public function actions()
    {
        return [
            'index' => [
                'class' => 'light\swagger\SwaggerAction',
                'restUrl' => \yii\helpers\Url::to([
                    '/api/default/json'
                ], true)
            ],
            'json' => [
                'class' => 'light\swagger\SwaggerApiAction',
                //'enableCache' => true,
                'scanDir' => [
                    Yii::getAlias('@app/modules/api'),
                    Yii::getAlias('@app/modules/logger'),
                    Yii::getAlias('@app/modules/attendance')
                ]
            ]
        ];
    }

    public function beforeAction($action)
    {
        if (! parent::beforeAction($action)) {
            return false;
        }

        $this->layout = 'guest-main';

        \Yii::$app->response->format = Response::FORMAT_HTML;

        return true;
    }
}
