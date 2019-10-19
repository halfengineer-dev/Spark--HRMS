<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\helpdesk;

use app\components\TModule;
use app\models\User;
use app\modules\helpdesk\assets\HelpdeskAsset;
use app\components\TController;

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

    public static function subNav()
    {
        return self::addMenu(\Yii::t('app', 'Helpdesk'), '#', 'key ', User::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//helpdesk', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Tickets'), '//helpdesk/ticket', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'My Tickets'), '//helpdesk/ticket/my', 'lock', User::hasRole('Employee')),
            TController::addMenu(\Yii::t('app', 'Pending Tickets'), '//helpdesk/ticket/pending', 'lock', (User::hasDepartment('IT') || User::hasDepartment('HR'))),
            // self::addMenu(\Yii::t('app', 'Ticket-Type'), '//helpdesk/ticket-type', 'lock', Module::isAdmin()),
            // self::addMenu(\Yii::t('app', 'Type'), '//helpdesk/type', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Permissions'), '//helpdesk/permission', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'My Permissions'), '//helpdesk/permission/my', 'lock', User::hasRole('Employee')),
            TController::addMenu(\Yii::t('app', 'Pending Perimissions'), '//helpdesk/permission/pending', 'lock', (User::hasDepartment('IT') || User::hasDepartment('HR')))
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
