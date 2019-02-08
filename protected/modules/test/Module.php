<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\test;
use app\components\TController;
use app\components\TModule;
use app\models\User;
/**
 * test module definition class
 */
class Module extends TModule
{
    const NAME = 'test';

    public $controllerNamespace = 'app\modules\test\controllers';
	
	//public $defaultRoute = 'test';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Tests'), '#', 'key ', Module::isAdmin(), [
           // TController::addMenu(\Yii::t('app', 'Home'), '//test', 'lock', Module::isAdmin()),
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
            
            'test/<id:\d+>/<title>' => 'test/post/view',
           // 'test/post/<id:\d+>/<file>' => 'test/post/image',
           //'test/category/<id:\d+>/<title>' => 'test/category/type'
        
        ];
    }
    */
    
}
