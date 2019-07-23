<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\payroll;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * payroll module definition class
 */
class Module extends TModule
{

    const NAME = 'payroll';

    public $controllerNamespace = 'app\modules\payroll\controllers';

    public $employeeModel = 'app\models\User';

    // public $defaultRoute = 'payroll';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Payroll'), '#', 'key ', User::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//payroll', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'List'), '//payroll/month', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Heads'), '//payroll/head', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'SalarySlips'), '//payroll/salary-slip', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Transfers'), '//payroll/transfer', 'lock', User::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Settings'), '//payroll/setting', 'lock', User::isAdmin())
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [
            
            'payroll/<id:\d+>/<title>' => 'payroll/post/view'
            // 'payroll/post/<id:\d+>/<file>' => 'payroll/post/image',
            // 'payroll/category/<id:\d+>/<title>' => 'payroll/category/type'
        
        ];
    }
}
