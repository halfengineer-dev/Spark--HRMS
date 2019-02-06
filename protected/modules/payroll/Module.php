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
	
	//public $defaultRoute = 'payroll';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Payrolls'), '#', 'key ', Module::isAdmin(), [
           // TController::addMenu(\Yii::t('app', 'Home'), '//payroll', 'lock', Module::isAdmin()),
        ]);
    }
    /*
    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }
    */
    
   /* public static function getRules()
    {
        return [
            
            'payroll/<id:\d+>/<title>' => 'payroll/post/view',
           // 'payroll/post/<id:\d+>/<file>' => 'payroll/post/image',
           //'payroll/category/<id:\d+>/<title>' => 'payroll/category/type'
        
        ];
    }
    */
    
}
