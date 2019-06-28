<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\helpdesk;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * helpdesk module definition class
 */
class Module extends TModule
{

    const NAME = 'helpdesk';

    public $controllerNamespace = 'app\modules\helpdesk\controllers';

    // public $defaultRoute = 'helpdesk';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Helpdesks'), '#', 'key ', User::isUser(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//helpdesk', 'lock', User::isUser()),
            TController::addMenu(\Yii::t('app', 'Ticket'), '//helpdesk/ticket', 'lock',  User::isUser()),
            TController::addMenu(\Yii::t('app', 'Ticket-Type'), '//helpdesk/ticket-type', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Type'), '//helpdesk/type', 'lock',  User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Permission'), '//helpdesk/permission', 'lock', User::isUser())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [

            'helpdesk/<id:\d+>/<title>' => 'helpdesk/post/view'
            // 'helpdesk/post/<id:\d+>/<file>' => 'helpdesk/post/image',
            // 'helpdesk/category/<id:\d+>/<title>' => 'helpdesk/category/type'
        ];
    }
}
