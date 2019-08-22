<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * attendance module definition class
 */
class Module extends TModule
{

    const NAME = 'attendance';

    public $controllerNamespace = 'app\modules\attendance\controllers';

    // public $defaultRoute = 'attendance';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Attendance'), '#', 'key ', User::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//attendance', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Events'), '//attendance/event', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Holidays'), '//attendance/holiday', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Record'), '//attendance/record', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Machine'), '//attendance/machine', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Leave Request'), '//attendance/leave-request', 'lock', User::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [
            
            'attendance/<id:\d+>/<title>' => 'attendance/post/view'
            // 'attendance/post/<id:\d+>/<file>' => 'attendance/post/image',
            // 'attendance/category/<id:\d+>/<title>' => 'attendance/category/type'
        
        ];
    }
}
