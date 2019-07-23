<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\helpdesk;

use app\components\TController;
use app\components\TModule;
use app\models\User;
use app\modules\helpdesk\assets\HelpdeskAsset;

/**
 * helpdesk module definition class
 */
class Module extends TModule
{

    const NAME = 'helpdesk';

    public $controllerNamespace = 'app\modules\helpdesk\controllers';
    public function init()
    {
        parent::init();
        if (\Yii::$app instanceof \yii\web\Application) {
            
            HelpdeskAsset::register(\Yii::$app->getView());
        }
        // custom initialization code goes here
    }

    // public $defaultRoute = 'helpdesk';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Helpdesk'), '#', 'key ', User::hasRole('Employee'), [
            TController::addMenu(\Yii::t('app', 'Home'), '//helpdesk', 'lock',  User::hasRole('Employee')),
            TController::addMenu(\Yii::t('app', 'Ticket'), '//helpdesk/ticket', 'lock',   User::hasRole('Employee')),
            TController::addMenu(\Yii::t('app', 'Ticket-Type'), '//helpdesk/ticket-type', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Type'), '//helpdesk/type', 'lock',  User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Permission'), '//helpdesk/permission', 'lock', User::hasRole('Employee'))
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
