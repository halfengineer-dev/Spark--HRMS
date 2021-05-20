<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\meal;
use app\components\TController;
use app\components\TModule;
use app\models\User;
/**
 * meal module definition class
 */
class Module extends TModule
{
    const NAME = 'meal';

    public $controllerNamespace = 'app\modules\meal\controllers';
	
	//public $defaultRoute = 'meal';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Meals'), '#', 'key ', Module::isAdmin() || User::hasDepartment("HR"), [
            TController::addMenu(\Yii::t('app', 'Home'), '//meal', 'home', Module::isAdmin() || User::hasDepartment("HR")),
            TController::addMenu(\Yii::t('app', 'Records'), '//meal/record', 'lock', Module::isAdmin()  || User::hasDepartment("HR")),
            TController::addMenu(\Yii::t('app', 'Consumers'), '//meal/consumer', 'lock', Module::isAdmin()  || User::hasDepartment("HR")),
        
        ]);
    }
    
    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }
    
    
   /* public static function getRules()
    {
        return [
            
            'meal/<id:\d+>/<title>' => 'meal/post/view',
           // 'meal/post/<id:\d+>/<file>' => 'meal/post/image',
           //'meal/category/<id:\d+>/<title>' => 'meal/category/type'
        
        ];
    }
    */
    
}
