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
namespace app\modules\vaccination;
use app\components\TController;
use app\components\TModule;
use app\models\User;
/**
 * vaccination module definition class
 */
class Module extends TModule
{
    const NAME = 'vaccination';

    public $controllerNamespace = 'app\modules\vaccination\controllers';
	
	//public $defaultRoute = 'vaccination';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Vaccinations'), '#', 'key ', User::hasDepartment("HR"), [
            TController::addMenu(\Yii::t('app', 'Home'), '//vaccination', 'lock', User::hasDepartment("HR")),
            TController::addMenu(\Yii::t('app', 'Records'), '//vaccination/record', 'lock', User::hasDepartment("HR")),
            TController::addMenu(\Yii::t('app', 'Record-Report'), '//vaccination/record/record-report', 'lock', User::hasDepartment("HR")),
            
        ]);
    }
    
    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }
   
    
   /* public static function getRules()
    {
        return [
            
            'vaccination/<id:\d+>/<title>' => 'vaccination/post/view',
           // 'vaccination/post/<id:\d+>/<file>' => 'vaccination/post/image',
           //'vaccination/category/<id:\d+>/<title>' => 'vaccination/category/type'
        
        ];
    }
    */
    
}
