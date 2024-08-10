<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\api;

use app\modules\api\models\AccessToken;
use app\components\TModule;

/**
 * Api module definition class
 */
class Module extends TModule
{

    /**
     *
     * @inheritdoc
     */
    public $controllerNamespace = 'app\modules\api\controllers';

    /**
     *
     * @inheritdoc
     */
    public $controllerMap = [
        'machine' => 'app\modules\attendance\controllers\api\MachineController'
    ];

    /**
     *
     * @inheritdoc
     */
    public function init()
    {
        parent::init();
    }

    public static function getRules()
    {
        return [
            [
                'class' => 'yii\rest\UrlRule',
                'pluralize' => false,
                'controller' => [
                    'api/event',
                    'api/machine'
                ]
            ]
        ];
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function beforeDelete($user_id)
    {
        AccessToken::deleteRelatedAll([
            'created_by_id' => $user_id
        ]);
    }
}
