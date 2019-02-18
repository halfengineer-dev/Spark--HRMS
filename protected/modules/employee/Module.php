<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\employee;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * employee module definition class
 */
class Module extends TModule
{

    const NAME = 'employee';

    public $controllerNamespace = 'app\modules\employee\controllers';

    // public $defaultRoute = 'employee';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Employees'), '#', 'key ', User::isUser(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//employee', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Profiles'), '//employee/profile', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Address'), '//employee/address', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Exit'), '//employee/exit', 'lock', Module::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [
            
            'employee/<id:\d+>/<title>' => 'employee/profile/view'
            // 'employee/post/<id:\d+>/<file>' => 'employee/post/image',
            // 'employee/category/<id:\d+>/<title>' => 'employee/category/type'
        
        ];
    }
}
