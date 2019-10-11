<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\attendance;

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
        return self::addMenu(\Yii::t('app', 'Attendance'), '#', 'key ', User::hasDepartment("HR") && User::hasRole('Manager'), [
            self::addMenu(\Yii::t('app', 'Home'), '//attendance/', 'lock', User::isAdmin()),
            self::addMenu(\Yii::t('app', 'Access-Card'), '//attendance/access-card', 'file', User::hasDepartment("HR") && User::hasRole('Manager')),
            self::addMenu(\Yii::t('app', 'Events'), '//attendance/event', 'lock', User::hasDepartment("HR") && User::hasRole('Manager')),
            self::addMenu(\Yii::t('app', 'Holidays'), '//attendance/holiday', 'lock', User::hasDepartment("HR") && User::hasRole('Manager')),
            self::addMenu(\Yii::t('app', 'Records'), '//attendance/record', 'lock', User::hasDepartment("HR") && User::hasRole('Manager')),
            self::addMenu(\Yii::t('app', 'Machine'), '//attendance/machine', 'lock', User::hasDepartment("HR") && User::hasRole('Manager')),
            self::addMenu(\Yii::t('app', 'Leave Requests'), '//attendance/leave-request', 'lock', User::hasDepartment("HR") && User::hasRole('Manager'))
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
